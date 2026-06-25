<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\User;
use App\Models\Facility;
use Illuminate\Http\Request;

class CafeApiController extends Controller
{
    /**
     * FR-003: Modul Rekomendasi Cafe Otomatis
     */
    public function recommendations(Request $request)
    {
        // Prioritaskan Session Auth (Web), lalu baru JWT/Token jika ada
        $user = auth()->check() ? auth()->user() : $this->getUserFromJwt($request);

        // Wizard rekomendasi hanya untuk user yang sudah login
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus login untuk menggunakan fitur rekomendasi kafe.',
                'redirect' => route('login'),
            ], 401);
        }

        $limit = $request->get('limit', 10);

        $cafes = Cafe::where('status', 'active')->with('facilities')->get();

        $recommended = [];

        // Deteksi apakah ini request dari form Wizard (Prioritaskan pencarian eksplisit)
        $isWizardSearch = $request->has('budget') || $request->has('suasana') || $request->has('fasilitas') || $request->has('city');

        // 1. Wizard Parameters Scoring (Explicit Search)
        if ($isWizardSearch) {
            $budget = $request->get('budget');
            $suasana = $request->get('suasana');
            $reqFacilities = $request->get('fasilitas');
            if (is_string($reqFacilities) && !empty($reqFacilities)) {
                $reqFacilities = explode(',', $reqFacilities);
            } else {
                $reqFacilities = [];
            }
            $city = $request->get('city');

            foreach ($cafes as $cafe) {
                $score = 10.0; // Base score

                if ($city && strtolower($cafe->city) === strtolower($city)) {
                    $score += 30.0;
                }

                $budgetMap = [
                    '$' => '<Rp25.000',
                    '$$' => 'Rp25.000-Rp50.000',
                    '$$$' => 'Rp50.000-Rp100.000',
                    '$$$$' => '>Rp100.000',
                ];
                $mappedBudget = $budgetMap[$budget] ?? $budget;
                if ($budget && $cafe->price_range === $mappedBudget) {
                    $score += 20.0;
                }

                if ($suasana) {
                    foreach ($cafe->vibe_array as $v) {
                        if (stripos($v, $suasana) !== false) {
                            $score += 20.0;
                            break;
                        }
                    }
                }

                if (!empty($reqFacilities)) {
                    $matchedFacs = 0;
                    foreach ($cafe->facilities as $f) {
                        foreach ($reqFacilities as $rf) {
                            if (stripos($f->name, trim($rf)) !== false || stripos($f->id, trim($rf)) !== false) {
                                $matchedFacs++;
                            }
                        }
                    }
                    if ($matchedFacs > 0) {
                        $score += min(20.0, ($matchedFacs / count($reqFacilities)) * 20.0);
                    }
                }

                $score += ($cafe->average_rating * 2.0);
                $score = min(100.0, max(0.0, $score));

                $distance = round(0.5 + (sin($cafe->id) + 1.0) * 2.25, 1);

                $recommended[] = [
                    'id' => $cafe->id,
                    'name' => $cafe->name,
                    'city' => $cafe->city,
                    'address' => $cafe->address,
                    'rating' => number_format($cafe->average_rating, 1),
                    'review_count' => $cafe->review_count,
                    'price_range' => $cafe->formatted_price_range,
                    'image' => $cafe->image,
                    'vibe' => $cafe->vibe,
                    'distance' => $distance,
                    'score_relevance' => round($score, 1)
                ];
            }

            // Urutkan berdasarkan relevansi terbesar
            usort($recommended, function ($a, $b) {
                return $b['score_relevance'] <=> $a['score_relevance'];
            });
            
        } 
        // 2. Jika tidak ada parameter wizard, cek riwayat favorit user
        elseif ($user && $user->favoriteCafes()->count() > 0) {
            $favorites = $user->favoriteCafes()->with('facilities')->get();
            $favCafeIds = $favorites->pluck('id')->toArray();

            $vibeCounts = [];
            $facilityCounts = [];
            $favCities = [];

            foreach ($favorites as $fav) {
                $favCities[] = $fav->city;
                foreach ($fav->vibe_array as $vibe) {
                    $vibeCounts[$vibe] = ($vibeCounts[$vibe] ?? 0) + 1;
                }
                foreach ($fav->facilities as $fac) {
                    $facilityCounts[$fac->name] = ($facilityCounts[$fac->name] ?? 0) + 1;
                }
            }

            arsort($vibeCounts);
            arsort($facilityCounts);
            $topVibes = array_slice(array_keys($vibeCounts), 0, 2);
            $topFacilities = array_slice(array_keys($facilityCounts), 0, 3);
            $preferredCity = count($favCities) > 0 ? array_values(array_slice(array_count_values($favCities), 0, 1, true))[0] : null;

            foreach ($cafes as $cafe) {
                if (in_array($cafe->id, $favCafeIds)) {
                    continue;
                }

                $score = 0.0;
                if ($preferredCity && $cafe->city === $preferredCity) $score += 20.0;
                foreach ($cafe->vibe_array as $v) {
                    if (in_array($v, $topVibes)) $score += 15.0;
                }
                foreach ($cafe->facilities as $f) {
                    if (in_array($f->name, $topFacilities)) $score += 10.0;
                }
                $score += ($cafe->average_rating * 4.0);
                $score = min(100.0, max(0.0, $score));
                $distance = round(0.5 + (sin($cafe->id) + 1.0) * 2.25, 1);

                $recommended[] = [
                    'id' => $cafe->id,
                    'name' => $cafe->name,
                    'city' => $cafe->city,
                    'address' => $cafe->address,
                    'rating' => number_format($cafe->average_rating, 1),
                    'review_count' => $cafe->review_count,
                    'price_range' => $cafe->formatted_price_range,
                    'image' => $cafe->image,
                    'vibe' => $cafe->vibe,
                    'distance' => $distance,
                    'score_relevance' => round($score, 1)
                ];
            }

            usort($recommended, function ($a, $b) {
                return $b['score_relevance'] <=> $a['score_relevance'];
            });
        }

        // 3. Fallback: popular cafes if preferences are insufficient
        if (count($recommended) === 0) {
            $popularCafes = Cafe::where('status', 'active')
                ->orderByDesc('average_rating')
                ->orderByDesc('review_count')
                ->take($limit)
                ->get();

            foreach ($popularCafes as $cafe) {
                $distance = round(0.5 + (sin($cafe->id) + 1.0) * 2.25, 1);
                $recommended[] = [
                    'id' => $cafe->id,
                    'name' => $cafe->name,
                    'city' => $cafe->city,
                    'address' => $cafe->address,
                    'rating' => number_format($cafe->average_rating, 1),
                    'review_count' => $cafe->review_count,
                    'price_range' => $cafe->formatted_price_range,
                    'image' => $cafe->image,
                    'vibe' => $cafe->vibe,
                    'distance' => $distance,
                    'score_relevance' => 85.0 // default relevance score for fallback
                ];
            }
        }

        // Paginate manually
        $page = (int)$request->get('page', 1);
        $offset = ($page - 1) * $limit;
        $slicedData = array_slice($recommended, $offset, $limit);

        return response()->json([
            'data' => $slicedData,
            'total' => count($recommended)
        ], 200);
    }

    /**
     * FR-004: Modul Filter Pencarian Cafe
     */
    public function search(Request $request)
    {
        $query = Cafe::where('status', 'active');

        // 1. Search Query (name, city, address)
        if ($request->has('query') && $request->get('query')) {
            $search = $request->get('query');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('city', 'like', '%' . $search . '%')
                  ->orWhere('address', 'like', '%' . $search . '%');
            });
        }

        // 2. Budget Filter
        if ($request->has('budget') && $request->get('budget')) {
            $budgetVal = $request->get('budget');
            $budgetMap = [
                '$' => '<Rp25.000',
                '$$' => 'Rp25.000-Rp50.000',
                '$$$' => 'Rp50.000-Rp100.000',
                '$$$$' => '>Rp100.000',
            ];
            $dbBudget = $budgetMap[$budgetVal] ?? $budgetVal;
            $query->where('price_range', $dbBudget);
        }

        // 3. Vibe (suasana) Filter
        if ($request->has('suasana') && $request->get('suasana')) {
            $suasana = $request->get('suasana');
            $query->where('vibe', 'like', '%' . $suasana . '%');
        }

        // 4. Facilities (fasilitas) Filter
        if ($request->has('fasilitas') && $request->get('fasilitas')) {
            $reqFacilities = $request->get('fasilitas');
            if (is_string($reqFacilities)) {
                $reqFacilities = explode(',', $reqFacilities);
            }

            // Filter cafes that have ALL specified facilities
            foreach ($reqFacilities as $facilityName) {
                $query->whereHas('facilities', function ($q) use ($facilityName) {
                    $q->where('facilities.name', 'like', '%' . trim($facilityName) . '%')
                      ->orWhere('facilities.id', trim($facilityName));
                });
            }
        }

        // 5. Hours (jam) Filter - Check for opening hours
        if ($request->has('jam') && $request->get('jam')) {
            $jam = $request->get('jam');
            $query->where('opening_hours', 'like', '%' . $jam . '%');
        }

        // Sort by average rating
        $query->orderByDesc('average_rating')->orderByDesc('review_count');

        $limit = $request->get('limit', 10);
        $paginated = $query->with('facilities')->paginate($limit);

        if ($paginated->isEmpty()) {
            return response()->json([
                'data' => [],
                'message' => 'Tidak ada cafe yang sesuai filter'
            ], 200);
        }

        return response()->json([
            'data' => $paginated->items(),
            'total' => $paginated->total(),
            'page' => $paginated->currentPage(),
            'last_page' => $paginated->lastPage()
        ], 200);
    }

    /**
     * FR-005: Modul Lihat Detail Cafe
     */
    public function show($id)
    {
        $cafe = Cafe::with(['facilities', 'reviews.user' => function ($q) {
            $q->select('id', 'name', 'avatar', 'bio');
        }])->find($id);

        if (!$cafe) {
            return response()->json([
                'message' => 'Cafe tidak ditemukan'
            ], 404);
        }

        // Cafe non-active hanya bisa dilihat oleh admin
        if ($cafe->status !== 'active' && (!auth()->check() || !auth()->user()->isAdmin())) {
            return response()->json([
                'message' => 'Cafe tidak ditemukan'
            ], 404);
        }

        // Fetch latest 10 reviews
        $reviews = $cafe->reviews()
            ->where('status', 'approved')
            ->with('user:id,name,avatar')
            ->latest()
            ->take(10)
            ->get();

        // Map photos array containing the main image as first item
        $photos = $cafe->image ? [$cafe->image] : ['https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800'];

        // Map data to the requested response format
        $response = [
            'id' => $cafe->id,
            'name' => $cafe->name,
            'address' => $cafe->address,
            'city' => $cafe->city,
            'maps_url' => $cafe->maps_url,
            'phone' => $cafe->phone,
            'description' => $cafe->description,
            'average_rating' => (float)$cafe->average_rating,
            'review_count' => $cafe->review_count,
            'price_range' => $cafe->formatted_price_range,
            'opening_hours' => $cafe->opening_hours,
            'is_24_hours' => (bool)$cafe->is_24_hours,
            'vibe' => $cafe->vibe,
            'facilities' => $cafe->facilities->map(function ($f) {
                return [
                    'id' => $f->id,
                    'name' => $f->name,
                    'icon' => $f->icon
                ];
            }),
            'categories' => [$cafe->vibe ?? 'Cafe'], // Mock categories with vibe
            'photos' => $photos,
            'reviews' => $reviews->map(function ($r) {
                return [
                    'id' => $r->id,
                    'user_id' => $r->user_id,
                    'user_name' => $r->user->name ?? 'Anonymous',
                    'rating' => $r->rating,
                    'comment' => $r->comment,
                    'created_at' => $r->created_at->toIso8601String()
                ];
            })
        ];

        return response()->json($response, 200);
    }

    /**
     * Decode JWT or custom token helper
     */
    private function getUserFromJwt(Request $request)
    {
        $authHeader = $request->header('Authorization');
        if ($authHeader && preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            $jwt = $matches[1];
            $parts = explode('.', $jwt);
            if (count($parts) === 3) {
                $payload = base64_decode(str_replace(['-', '_'], ['+', '/'], $parts[1]));
                if ($payload) {
                    $data = json_decode($payload, true);
                    if (isset($data['sub'])) {
                        return User::find($data['sub']);
                    }
                    if (isset($data['user_id'])) {
                        return User::find($data['user_id']);
                    }
                    if (isset($data['id'])) {
                        return User::find($data['id']);
                    }
                }
            }
            // Helper for manual debug tokens
            if (is_numeric($jwt)) {
                return User::find((int)$jwt);
            }
            if (str_starts_with($jwt, 'jwt_user_')) {
                $userId = (int)str_replace('jwt_user_', '', $jwt);
                return User::find($userId);
            }
        }

        // Fallback to web session auth
        return auth()->guard('web')->check() ? auth()->guard('web')->user() : null;
    }
}
