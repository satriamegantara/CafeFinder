<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Cafe;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Http\Request;

class CafeController extends Controller
{
    public function home(Request $request)
    {
        $totalCafes = Cafe::where('status', 'active')->count();
        $totalReviews = Cafe::where('status', 'active')->sum('review_count');
        $totalUsers = User::count();
        $featuredCafes = Cafe::where('status', 'active')
            ->with('facilities')
            ->orderByDesc('average_rating')
            ->orderByDesc('review_count')
            ->take(6)
            ->get();

        return view('public.home', compact('totalCafes', 'totalReviews', 'totalUsers', 'featuredCafes'));
    }

    public function index(Request $request)
    {
        // Load user favorites early so views can safely call contains()
        if (auth()->check()) {
            auth()->user()->load('favoriteCafes');
        }

        $query = Cafe::where('status', 'active');

        // Search Query
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('city', 'like', '%' . $search . '%')
                    ->orWhere('address', 'like', '%' . $search . '%');
            });
        }

        // Catat seluruh keyword pencarian & filter ke activity log (Untuk Laporan Top Searches AC-3)
        // Kita hanya catat jika ada request filter / pencarian apa pun.
        if ($request->anyFilled(['search', 'vibes', 'cities', 'facilities'])) {
            $keywordsToLog = [];
            if ($request->filled('search')) $keywordsToLog[] = $request->search;
            
            if ($request->filled('vibes') && is_array($request->vibes)) {
                foreach($request->vibes as $v) $keywordsToLog[] = $v;
            }
            
            if ($request->filled('cities') && is_array($request->cities)) {
                foreach($request->cities as $c) $keywordsToLog[] = $c;
            }

            // Jika ada filter facility, kita catat ID-nya jika bisa. Tapi untuk Laporan bagusnya teks. 
            // Kita catat ID dulu, atau bisa di mapping query terpisah. Kita skip atau log 'Fasilitas-'.$id
            if ($request->filled('facilities') && is_array($request->facilities)) {
                foreach($request->facilities as $fid) {
                    $facName = \App\Models\Facility::find($fid)?->name;
                    if($facName) $keywordsToLog[] = $facName;
                }
            }

            foreach($keywordsToLog as $kw) {
                \App\Models\ActivityLog::record('search', auth()->id(), null, null, ['keyword' => $kw]);
            }
        }

        // Filter by City
        if ($request->has('cities') && is_array($request->cities)) {
            $query->whereIn('city', $request->cities);
        }

        // Filter by operational hours
        if ($request->has('operational_hours') && is_array($request->operational_hours)) {
            $hoursFilters = $request->operational_hours;
            $query->where(function ($q) use ($hoursFilters) {
                foreach ($hoursFilters as $filter) {
                    if ($filter === 'open_now') {
                        $currentTime = now('Asia/Jakarta')->format('H:i');
                        $q->orWhere(function ($subQ) use ($currentTime) {
                            $subQ->whereNotNull('opening_hours')
                                ->whereRaw("
                                    CASE 
                                        WHEN opening_hours LIKE '%24 jam%' OR opening_hours LIKE '%24 Jam%' OR opening_hours = '00:00 - 24:00' THEN 1
                                        WHEN opening_hours LIKE '%-%' THEN
                                            CASE 
                                                WHEN SUBSTRING_INDEX(opening_hours, ' - ', -1) >= SUBSTRING_INDEX(opening_hours, ' - ', 1) THEN
                                                    ? >= SUBSTRING_INDEX(opening_hours, ' - ', 1) AND ? <= SUBSTRING_INDEX(opening_hours, ' - ', -1)
                                                ELSE
                                                    ? >= SUBSTRING_INDEX(opening_hours, ' - ', 1) OR ? <= SUBSTRING_INDEX(opening_hours, ' - ', -1)
                                            END
                                        ELSE 0
                                    END
                                 ", [$currentTime, $currentTime, $currentTime, $currentTime]);
                        });
                    }

                    if ($filter === 'open_24') {
                        $q->orWhere('opening_hours', 'like', '%24 jam%')
                            ->orWhere('opening_hours', 'like', '%24 Jam%')
                            ->orWhere('opening_hours', 'like', '%24Hour%')
                            ->orWhere('opening_hours', '00:00 - 24:00');
                    }

                    if ($filter === 'open_early') {
                        $q->orWhere(function ($subQ) {
                            $subQ->whereNotNull('opening_hours')
                                ->whereRaw("SUBSTRING_INDEX(opening_hours, ' - ', 1) <= '09:00'");
                        });
                    }

                    if ($filter === 'close_late') {
                        $q->orWhere(function ($subQ) {
                            $subQ->whereNotNull('opening_hours')
                                ->whereRaw("
                                    SUBSTRING_INDEX(opening_hours, ' - ', -1) >= '22:00' 
                                    OR SUBSTRING_INDEX(opening_hours, ' - ', -1) < SUBSTRING_INDEX(opening_hours, ' - ', 1)
                                    OR opening_hours LIKE '%24%'
                                 ");
                        });
                    }
                }
            });
        }

        // Filter by facilities
        if ($request->has('facilities') && is_array($request->facilities)) {
            $facilityIds = $request->facilities;
            foreach ($facilityIds as $facilityId) {
                $query->whereHas('facilities', function ($q) use ($facilityId) {
                    $q->where('facilities.id', $facilityId);
                });
            }
        }

        // Filter by price range (budget)
        if ($request->has('price_range') && $request->price_range) {
            $budgetMap = [
                '$' => '<Rp25.000',
                '$$' => 'Rp25.000-Rp50.000',
                '$$$' => 'Rp50.000-Rp100.000',
                '$$$$' => '>Rp100.000',
            ];
            $dbBudget = $budgetMap[$request->price_range] ?? $request->price_range;
            $query->where('price_range', $dbBudget);
        }

        // Filter by vibe
        if ($request->has('vibes') && is_array($request->vibes) && count(array_filter($request->vibes)) > 0) {
            $vibes = array_filter($request->vibes);
            $query->where(function ($q) use ($vibes) {
                foreach ($vibes as $v) {
                    $q->orWhere('vibe', 'like', '%' . $v . '%');
                }
            });
        }

        // Filter by rating
        if ($request->has('min_rating') && $request->min_rating) {
            $query->where('average_rating', '>=', $request->min_rating);
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        $priceOrderMap = [
            '<Rp25.000' => 1,
            'Rp25.000-Rp50.000' => 2,
            'Rp50.000-Rp100.000' => 3,
            '>Rp100.000' => 4,
        ];
        $allowedSorts = ['latest', 'rating', 'reviews', 'price_low', 'price_high'];

        switch ($sort) {
            case 'rating':
                $query->orderByDesc('average_rating')->orderByDesc('review_count');
                break;
            case 'reviews':
                $query->orderByDesc('review_count');
                break;
            case 'price_low':
                $query->orderByRaw("FIELD(price_range, '<Rp25.000', 'Rp25.000-Rp50.000', 'Rp50.000-Rp100.000', '>Rp100.000') ASC");
                break;
            case 'price_high':
                $query->orderByRaw("FIELD(price_range, '>Rp100.000', 'Rp50.000-Rp100.000', 'Rp25.000-Rp50.000', '<Rp25.000') ASC");
                break;
            default:
                $query->latest();
        }

        $cafes = $query->with('facilities')->paginate(12)->withQueryString();
        $facilities = Facility::all();
        $totalCafes = $cafes->total();

        // Personalized Auto Recommendation for the page
        $user = auth()->user();
        $recommendedCafes = collect();
        if ($user) {
            $favorites = $user->favoriteCafes()->with('facilities')->get();
            if ($favorites->count() > 0) {
                $favCafeIds = $favorites->pluck('id')->toArray();

                // Extract favorite vibes and facilities
                $favVibes = [];
                $favFacIds = [];
                foreach ($favorites as $fav) {
                    $favVibes = array_merge($favVibes, $fav->vibe_array);
                    $favFacIds = array_merge($favFacIds, $fav->facilities->pluck('id')->toArray());
                }

                $vibeCounts = array_count_values($favVibes);
                arsort($vibeCounts);
                $topVibes = array_slice(array_keys($vibeCounts), 0, 2);

                $facCounts = array_count_values($favFacIds);
                arsort($facCounts);
                $topFacIds = array_slice(array_keys($facCounts), 0, 3);

                // Get other cafes and calculate match percentage
                $allActiveCafes = Cafe::where('status', 'active')
                    ->whereNotIn('id', $favCafeIds)
                    ->with('facilities')
                    ->get();

                $scoredCafes = collect();
                foreach ($allActiveCafes as $cafe) {
                    $score = 40.0; // Base score

                    // Vibe match
                    foreach ($cafe->vibe_array as $v) {
                        if (in_array($v, $topVibes)) {
                            $score += 20.0;
                        }
                    }

                    // Facility match
                    foreach ($cafe->facilities as $f) {
                        if (in_array($f->id, $topFacIds)) {
                            $score += 10.0;
                        }
                    }

                    // Rating match
                    $score += ($cafe->average_rating * 2.0);
                    $score = min(100.0, max(0.0, $score));

                    $cafe->score_relevance = round($score, 1);
                    $scoredCafes->push($cafe);
                }

                $recommendedCafes = $scoredCafes->sortByDesc('score_relevance')->take(3);
            }
        }

        if ($recommendedCafes->isEmpty()) {
            // Guest fallback - recommend top 3 popular cafes
            $recommendedCafes = Cafe::where('status', 'active')
                ->with('facilities')
                ->orderByDesc('average_rating')
                ->orderByDesc('review_count')
                ->take(3)
                ->get()
                ->map(function ($cafe) {
                    $cafe->score_relevance = 85.0; // default score
                    return $cafe;
                });
        }

        return view('public.cafes.index', compact('cafes', 'facilities', 'totalCafes', 'recommendedCafes'));
    }

    public function show($id)
    {
        // Load user favorites early so views can safely call contains()
        if (auth()->check()) {
            auth()->user()->load('favoriteCafes');
        }

        // Untuk user biasa, hanya tampilkan cafe yang aktif
        if (auth()->guest() || !auth()->user()->isAdmin()) {
            $cafe = Cafe::where('id', $id)
                ->where('status', 'active')
                ->with(['facilities', 'reviews.user', 'menuItems', 'galleries'])
                ->firstOrFail();
        } else {
            // Admin bisa melihat semua cafe (termasuk yang soft-deleted)
            $cafe = Cafe::withTrashed()
                ->with(['facilities', 'reviews.user', 'galleries'])
                ->findOrFail($id);
        }

        return view('public.cafes.show', compact('cafe'));
    }
}