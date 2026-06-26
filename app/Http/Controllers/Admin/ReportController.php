<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Cafe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // ── Parameter Laporan sesuai SRS ──────────────────────────────────
        $period     = $request->get('period', 'monthly');
        $reportType = $request->get('type', 'all'); // pengguna, cafe, rating, filter, all
        $date       = $request->get('date', now()->format('Y-m-d'));
        $month      = $request->get('month', now()->month);
        $year       = $request->get('year', now()->year);

        // ── Penentuan Rentang Tanggal ─────────────────────────────────────
        if ($period === 'daily') {
            $startDate = Carbon::parse($date)->startOfDay();
            $endDate   = Carbon::parse($date)->endOfDay();
            $days      = 1;
        } elseif ($period === 'weekly') {
            $startDate = now()->startOfWeek();
            $endDate   = now()->endOfWeek();
            $days      = 7;
        } elseif ($period === 'yearly') {
            $startDate = Carbon::create($year, 1, 1)->startOfYear();
            $endDate   = Carbon::create($year, 12, 31)->endOfYear();
            $days      = 365;
        } else { // monthly
            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate   = Carbon::create($year, $month, 1)->endOfMonth();
            $days      = Carbon::create($year, $month, 1)->daysInMonth;
        }

        // ── Ringkasan statistik utama ─────────────────────────────────────
        $summary = [
            'total_users'    => User::where('role', 'member')->count(),
            'new_users'      => User::where('role', 'member')
                                    ->whereBetween('created_at', [$startDate, $endDate])
                                    ->count(),
            'total_reviews'  => Review::count(),
            'new_reviews'    => Review::whereBetween('created_at', [$startDate, $endDate])->count(),
            'avg_rating'     => round(Review::where('status', 'approved')->avg('rating') ?? 0, 2),
            'total_cafes'    => Cafe::count(),
        ];

        // ── Grafik pengguna aktif per hari (berdasarkan activity_logs login) ─
        $dailyLogins = ActivityLog::selectRaw('DATE(created_at) as date, COUNT(DISTINCT user_id) as count')
            ->where('action', 'login')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // ── Top 10 cafe berdasarkan jumlah review ─────────────────────────
        $topCafes = Cafe::select('id', 'name', 'average_rating', 'review_count', 'image')
            ->whereHas('reviews', function ($q) use ($startDate, $endDate) {
                $q->where('status', 'approved')
                  ->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->withCount(['reviews as reviews_in_period' => function ($q) use ($startDate, $endDate) {
                $q->where('status', 'approved')
                  ->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->orderByDesc('reviews_in_period')
            ->take(10)
            ->get();

        // ── Top 5 filter / keyword pencarian terpopuler ───────────────────
        // SQLite tidak mendukung JSON_UNQUOTE, jadi ambil JSON_EXTRACT saja
        // (SQLite sudah mengembalikan nilai skalar sebagai string tanpa tanda kutip).
        $keywordExpr = DB::connection()->getDriverName() === 'sqlite'
            ? "JSON_EXTRACT(properties, '$.keyword')"
            : "JSON_UNQUOTE(JSON_EXTRACT(properties, '$.keyword'))";

        $topSearches = ActivityLog::select(
                DB::raw("$keywordExpr as keyword"),
                DB::raw('COUNT(*) as count')
            )
            ->where('action', 'search')
            ->whereNotNull('properties')
            ->whereRaw("$keywordExpr IS NOT NULL")
            ->whereRaw("$keywordExpr != ''")
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('keyword')
            ->orderByDesc('count')
            ->take(5)
            ->get()
            ->map(function ($row) {
                $keyword = $row->keyword;
                if (is_string($keyword) && ($keyword === 'null' || $keyword === '')) {
                    return null;
                }
                $row->keyword = $keyword;
                return $row;
            })
            ->filter()
            ->values();

        // ── Tren Review (Dinamis sesuai Filter) (TC-060) ──────────────────
        $reviewTrend = [];
        if ($period === 'yearly') {
            // Jika tahunan, tampilkan Jan - Des tahun tersebut
            for ($m = 1; $m <= 12; $m++) {
                $d = Carbon::create($year, $m, 1);
                $count = Review::whereYear('created_at', $year)
                                ->whereMonth('created_at', $m)
                                ->count();
                $reviewTrend[] = [
                    'label' => $d->translatedFormat('M'),
                    'count' => $count
                ];
            }
        } else {
            // Selain itu, tampilkan 12 bulan terakhir mundur dari $endDate
            for ($i = 11; $i >= 0; $i--) {
                $d = $endDate->copy()->subMonths($i);
                $count = Review::whereYear('created_at', $d->year)
                                ->whereMonth('created_at', $d->month)
                                ->count();
                $reviewTrend[] = [
                    'label' => $d->translatedFormat('M Y'),
                    'count' => $count,
                ];
            }
        }

        // ── Distribusi rating (1–5 bintang) ───────────────────────────────
        $ratingDistribution = Review::select('rating', DB::raw('COUNT(*) as count'))
            ->where('status', 'approved')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('rating')
            ->orderBy('rating')
            ->pluck('count', 'rating');

        // Build complete 1-5 array
        $ratingDist = collect(range(1, 5))->mapWithKeys(
            fn($r) => [$r => $ratingDistribution->get($r, 0)]
        );

        // ── Isi tanggal yang hilang pada dailyLogins ───────────────────────
        $dateLabels   = [];
        $loginCounts  = [];
        for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
            $label           = $d->format('Y-m-d');
            $dateLabels[]    = $d->format('d M');
            $loginCounts[]   = $dailyLogins->get($label)?->count ?? 0;
        }

        return view('admin.reports.index', compact(
            'summary',
            'topCafes',
            'topSearches',
            'reviewTrend',
            'ratingDist',
            'dateLabels',
            'loginCounts',
            'month',
            'year',
            'period',
            'reportType',
            'date',
            'endDate',
        ));
    }

}
