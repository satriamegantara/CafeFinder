@extends('layouts.admin')

@section('title', 'Laporan & Statistik - Admin CafeFinder')
@section('page-title', 'Laporan & Statistik')
@section('page-description', 'Dashboard analitik lengkap: pengguna, kafe, review, dan pencarian')

@push('styles')
    <style>
        .report-filter {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .report-filter select {
            padding: 0.625rem 1rem;
            border: 1.5px solid var(--gray-200);
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            background: var(--white);
            transition: all 0.2s;
            cursor: pointer;
        }

        .report-filter select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(74, 52, 42, 0.08);
        }

        @media (max-width: 640px) {
            .report-filter-area {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 1rem !important;
            }

            .page-actions {
                display: flex;
                gap: 0.5rem;
                width: 100%;
            }

            .page-actions button {
                flex: 1;
            }
        }

        .stats-grid-6 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        @media(min-width: 768px) {
            .stats-grid-6 {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media(min-width: 1200px) {
            .stats-grid-6 {
                grid-template-columns: repeat(6, 1fr);
            }
        }

        .summary-card {
            background: var(--white);
            border-radius: 18px;
            padding: 1.25rem;
            border: 1px solid var(--gray-100);
            text-align: center;
            transition: all 0.3s;
        }

        .summary-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.06);
            border-color: var(--gray-200);
        }

        .summary-card .sc-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.75rem;
            font-size: 1.1rem;
        }

        .summary-card .sc-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-800);
            line-height: 1;
            margin-bottom: 0.25rem;
        }

        .summary-card .sc-label {
            font-size: 0.75rem;
            color: var(--gray-500);
            font-weight: 500;
        }

        .chart-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .chart-grid-full {
            grid-column: 1 / -1;
        }

        .chart-card {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--gray-100);
            padding: 1.5rem;
        }

        .chart-card-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .chart-card-title i {
            color: var(--primary);
            font-size: 0.875rem;
        }

        .chart-container {
            position: relative;
            width: 100%;
        }

        .chart-container.line-chart {
            height: 280px;
        }

        .chart-container.bar-chart {
            height: 280px;
        }

        .chart-container.donut-chart {
            height: 260px;
        }

        /* Top Cafes Table */
        .rank-badge {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--white);
        }

        .rank-1 {
            background: linear-gradient(135deg, #F59E0B, #D97706);
        }

        .rank-2 {
            background: linear-gradient(135deg, #9CA3AF, #6B7280);
        }

        .rank-3 {
            background: linear-gradient(135deg, #CD7F32, #A0522D);
        }

        .rank-default {
            background: var(--gray-300);
            color: var(--gray-700);
        }

        .cafe-thumb {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
            background: var(--gray-100);
        }

        /* Search keyword cards */
        .keyword-list {
            display: flex;
            flex-direction: column;
            gap: 0.625rem;
        }

        .keyword-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.875rem 1rem;
            background: var(--gray-50);
            border-radius: 12px;
            transition: all 0.2s;
        }

        .keyword-item:hover {
            background: var(--gray-100);
        }

        .keyword-text {
            font-weight: 600;
            color: var(--gray-700);
            font-size: 0.9375rem;
        }

        .keyword-count {
            background: var(--primary);
            color: var(--white);
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .empty-state {
            text-align: center;
            padding: 2rem;
            color: var(--gray-400);
            font-size: 0.875rem;
        }

        .empty-state i {
            font-size: 2rem;
            margin-bottom: 0.75rem;
            display: block;
        }

        @media(max-width: 992px) {
            .chart-grid {
                grid-template-columns: 1fr;
            }
        }

        /* PRINT STYLES (TC-061.1) */
        @media print {
            @page {
                margin: 1.5cm;
                size: A4;
            }

            body {
                background: #fff !important;
                color: #000 !important;
            }

            .sidebar,
            .navbar,
            .btn,
            .page-actions,
            .report-filter-area,
            .btn-set-filter,
            .empty-state-wrapper button {
                display: none !important;
            }

            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }

            .chart-card {
                box-shadow: none !important;
                border: 1px solid #eee !important;
                break-inside: avoid;
                margin-bottom: 2rem !important;
            }

            .chart-grid {
                display: block !important;
            }

            .sc-icon {
                display: none !important;
            }

            .summary-card {
                border: 1px solid #eee !important;
                box-shadow: none !important;
            }

            .print-header {
                display: block !important;
                text-align: center;
                margin-bottom: 2.5rem;
                border-bottom: 2px solid var(--coffee-dark);
                padding-bottom: 1rem;
            }
        }

        .print-header {
            display: none;
        }

        /* MODAL PICKER STYLES (TC-066) */
        .filter-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(37, 23, 16, 0.4);
            backdrop-filter: blur(8px);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }

        .filter-modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .filter-modal-content {
            background: var(--white);
            width: 90%;
            max-width: 440px;
            border-radius: 32px;
            padding: 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transform: scale(0.9);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .filter-modal-overlay.active .filter-modal-content {
            transform: scale(1);
        }

        .modal-title-alt {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--coffee-dark);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .filter-group-alt {
            margin-bottom: 1.5rem;
        }

        .filter-label-alt {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--gray-400);
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .period-options-alt {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }

        .period-btn-alt {
            padding: 0.75rem;
            border: 1.5px solid var(--gray-100);
            border-radius: 16px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 700;
            color: var(--gray-500);
            font-size: 0.9rem;
        }

        .period-btn-alt:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .period-btn-alt.active {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(74, 52, 42, 0.2);
        }

        .form-control-alt {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border-radius: 16px;
            border: 1.5px solid var(--gray-100);
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            color: var(--coffee-dark);
            outline: none;
            transition: all 0.2s;
        }

        .form-control-alt:focus {
            border-color: var(--primary);
        }

        .confirm-btn-alt {
            width: 100%;
            padding: 1rem;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: 18px;
            font-weight: 800;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
        }

        .confirm-btn-alt:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(74, 52, 42, 0.2);
        }

        /* Target Filter Button in page actions */
        .btn-set-filter {
            background: var(--white);
            border: 1px solid var(--gray-200);
            padding: 0.625rem 1.25rem;
            border-radius: 12px;
            font-weight: 700;
            color: var(--coffee-dark);
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.2s;
        }

        .btn-set-filter:hover {
            border-color: var(--primary);
            background: var(--gray-50);
        }
    </style>
@endpush

@section('page-actions')
    <div class="print-header">
        <h1 style="color: var(--coffee-dark); margin-bottom: 0.5rem;">LAPORAN STATISTIK CAFEFINDER</h1>
        <p style="color: var(--gray-500); font-weight: 600;">Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }}</p>
    </div>
    <div class="report-filter-area"
        style="display: flex; justify-content: space-between; align-items: center; width: 100%; gap: 1.5rem;">
        {{-- Display Parameter Aktif --}}
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div class="active-filter-badge"
                style="background: rgba(74, 52, 42, 0.05); padding: 0.5rem 1rem; border-radius: 10px; border: 1px solid rgba(74, 52, 42, 0.1);">
                <i class="fas fa-history" style="color: var(--primary); margin-right: 0.5rem;"></i>
                <span style="font-size: 0.85rem; font-weight: 700; color: var(--coffee-dark);">
                    @if($period === 'daily') Hari: {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
                    @elseif($period === 'weekly') Minggu Ini
                    @elseif($period === 'monthly') Bulan: {{ \Carbon\Carbon::create(null, $month)->translatedFormat('F') }}
                        {{ $year }}
                    @else Tahun: {{ $year }}
                    @endif
                </span>
            </div>

            <button class="btn-set-filter" onclick="toggleFilterModal()" title="Set Parameter Laporan"
                style="padding: 0.625rem; width: 38px; justify-content: center;">
                <i class="fas fa-sliders-h"></i>
            </button>
        </div>

        {{-- Tombol Aksi (Kanan) --}}
        <div style="display: flex; gap: 0.5rem; flex-shrink: 0;">
            <button onclick="window.print()" class="btn btn-primary"
                style="background: var(--danger); border-color: var(--danger); font-size: 0.8125rem; border-radius: 12px; height: 38px; padding: 0 1.25rem;">
                <i class="fas fa-file-pdf"></i> PDF
            </button>
            <button onclick="exportExcel()" class="btn btn-primary"
                style="background: var(--success); border-color: var(--success); font-size: 0.8125rem; border-radius: 12px; height: 38px; padding: 0 1.25rem;">
                <i class="fas fa-file-excel"></i> Excel
            </button>
        </div>
    </div>

    {{-- MODAL FILTER PICKER (Berdasarkan Referensi Gambar SRS) --}}
    <div class="filter-modal-overlay" id="filterModal" onclick="if(event.target === this) toggleFilterModal()">
        <div class="filter-modal-content">
            <h3 class="modal-title-alt"><i class="fas fa-calendar-check"></i> Select Parameters</h3>

            <form action="{{ route('admin.reports.index') }}" method="GET" id="altFilterForm">
                {{-- Periode --}}
                <div class="filter-group-alt">
                    <label class="filter-label-alt">Rentang Waktu</label>
                    <div class="period-options-alt">
                        <div class="period-btn-alt {{ $period === 'daily' ? 'active' : '' }}"
                            onclick="selectPeriod('daily')">Harian</div>
                        <div class="period-btn-alt {{ $period === 'weekly' ? 'active' : '' }}"
                            onclick="selectPeriod('weekly')">Mingguan</div>
                        <div class="period-btn-alt {{ $period === 'monthly' ? 'active' : '' }}"
                            onclick="selectPeriod('monthly')">Bulanan</div>
                        <div class="period-btn-alt {{ $period === 'yearly' ? 'active' : '' }}"
                            onclick="selectPeriod('yearly')">Tahunan</div>
                    </div>
                    <input type="hidden" name="period" id="altPeriodInput" value="{{ $period }}">
                </div>

                {{-- Dinamis based on period --}}
                <div class="filter-group-alt" id="dateSelectGroup"
                    style="display: {{ $period === 'daily' ? 'block' : 'none' }};">
                    <label class="filter-label-alt">Pilih Tanggal</label>
                    <input type="date" name="date" class="form-control-alt" value="{{ $date }}">
                </div>

                <div id="monthYearGroup"
                    style="display: {{ ($period === 'monthly' || $period === 'yearly') ? 'block' : 'none' }};">
                    <div class="filter-group-alt">
                        <label class="filter-label-alt">Tahun</label>
                        <select name="year" class="form-control-alt">
                            @for($y = now()->year; $y >= now()->year - 4; $y--)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="filter-group-alt" id="monthSelectGroup"
                        style="display: {{ $period === 'monthly' ? 'block' : 'none' }};">
                        <label class="filter-label-alt">Bulan</label>
                        <select name="month" class="form-control-alt">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>

                {{-- Jenis Laporan (SRS Requirement) --}}
                <div class="filter-group-alt">
                    <label class="filter-label-alt">Jenis Laporan</label>
                    <select name="type" class="form-control-alt" style="border-color: var(--primary);">
                        <option value="all" {{ $reportType === 'all' ? 'selected' : '' }}>Semua Laporan</option>
                        <option value="pengguna" {{ $reportType === 'pengguna' ? 'selected' : '' }}>Pengguna Aktif</option>
                        <option value="cafe" {{ $reportType === 'cafe' ? 'selected' : '' }}>Cafe Terpopuler</option>
                        <option value="rating" {{ $reportType === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                        <option value="filter" {{ $reportType === 'filter' ? 'selected' : '' }}>Filter Terpopuler</option>
                    </select>
                </div>

                <button type="submit" class="confirm-btn-alt">Confirm & Update</button>
            </form>
        </div>
    </div>
@endsection

@section('content')

    @php
        $hasActivity = ($summary['new_users'] > 0 || $summary['new_reviews'] > 0 || collect($loginCounts)->sum() > 0 || $topCafes->count() > 0);
    @endphp

    @if(!$hasActivity)
        <div class="empty-state-wrapper"
            style="padding: 5rem 2rem; text-align: center; background: var(--white); border-radius: 32px; border: 2px dashed var(--gray-200); margin-top: 2rem;">
            <div style="font-size: 4rem; color: var(--gray-200); margin-bottom: 1.5rem;">
                <i class="fas fa-folder-open"></i>
            </div>
            <h2 style="color: var(--coffee-dark); font-weight: 800; margin-bottom: 0.5rem;">Data Tidak Tersedia</h2>
            <p style="color: var(--gray-500); font-weight: 500; max-width: 400px; margin: 0 auto 2rem;">
                Tidak ditemukan aktivitas atau ulasan apapun pada periode yang Anda pilih. Silakan atur kembali parameter
                laporan Anda.
            </p>
            <button class="btn-set-filter" onclick="toggleFilterModal()"
                style="margin: 0 auto; background: var(--primary); color: white; border: none; padding: 0.875rem 1.5rem; border-radius: 14px;">
                <i class="fas fa-sliders-h" style="margin-right: 0.5rem;"></i> Atur Filter Sekarang
            </button>
        </div>
    @endif

    @if($hasActivity)

        <div class="report-content-area">

            {{-- Ringkasan Angka (HANYA MUNCUL DI "SEMUA LAPORAN") --}}
            @if($reportType === 'all')
                <div class="stats-grid-6" style="margin-bottom: 2rem;">
                    <div class="summary-card">
                        <div class="sc-icon"
                            style="background: linear-gradient(135deg, rgba(74,52,42,0.15), rgba(74,52,42,0.06)); color: var(--primary);">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="sc-value">{{ $summary['total_users'] ?: '-' }}</div>
                        <div class="sc-label">Total User</div>
                    </div>
                    <div class="summary-card">
                        <div class="sc-icon"
                            style="background: linear-gradient(135deg, rgba(34,197,94,0.15), rgba(34,197,94,0.06)); color: #22c55e;">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="sc-value">{{ $summary['new_users'] ?: '-' }}</div>
                        <div class="sc-label">User Baru</div>
                    </div>
                    <div class="summary-card">
                        <div class="sc-icon"
                            style="background: linear-gradient(135deg, rgba(59,130,246,0.15), rgba(59,130,246,0.06)); color: #3b82f6;">
                            <i class="fas fa-coffee"></i>
                        </div>
                        <div class="sc-value">{{ $summary['total_cafes'] ?: '-' }}</div>
                        <div class="sc-label">Total Kafe</div>
                    </div>
                    <div class="summary-card">
                        <div class="sc-icon"
                            style="background: linear-gradient(135deg, rgba(168,85,247,0.15), rgba(168,85,247,0.06)); color: #a855f7;">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="sc-value">{{ $summary['avg_rating'] ?: '-' }}</div>
                        <div class="sc-label">Avg Rating</div>
                    </div>
                    <div class="summary-card">
                        <div class="sc-icon"
                            style="background: linear-gradient(135deg, rgba(236,72,153,0.15), rgba(236,72,153,0.06)); color: #ec4899;">
                            <i class="fas fa-comment-alt"></i>
                        </div>
                        <div class="sc-value">{{ $summary['total_reviews'] ?: '-' }}</div>
                        <div class="sc-label">Total Review</div>
                    </div>
                    <div class="summary-card">
                        <div class="sc-icon"
                            style="background: linear-gradient(135deg, rgba(249,115,22,0.15), rgba(249,115,22,0.06)); color: #f97316;">
                            <i class="fas fa-history"></i>
                        </div>
                        <div class="sc-value">{{ $summary['new_reviews'] ?: '-' }}</div>
                        <div class="sc-label">Review Baru</div>
                    </div>
                </div>
            @endif

            {{-- CHART AREA --}}
            <div class="chart-grid">
                {{-- Login Activity --}}
                @if($reportType === 'all' || $reportType === 'pengguna')
                    <div class="chart-card {{ $reportType !== 'all' ? 'chart-grid-full' : '' }}">
                        <h3 class="chart-card-title"><i class="fas fa-chart-line"></i> Grafik Pengguna Aktif (Login)</h3>
                        <div class="chart-container line-chart">
                            <canvas id="dailyLoginChart"></canvas>
                        </div>
                    </div>
                @endif

                {{-- Rating Distribution --}}
                @if($reportType === 'all' || $reportType === 'rating')
                    <div class="chart-card {{ $reportType !== 'all' ? 'chart-grid-full' : '' }}">
                        <h3 class="chart-card-title"><i class="fas fa-chart-pie"></i> Distribusi Rating</h3>
                        <div class="chart-container donut-chart">
                            <canvas id="ratingDonutChart"></canvas>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Review Trend (HANYA ALL) --}}
            @if($reportType === 'all')
                <div class="chart-grid" style="margin-top: 2rem;">
                    <div class="chart-card chart-grid-full">
                        <h3 class="chart-card-title">
                            <i class="fas fa-chart-area"></i>
                            Tren Review Tahun {{ $year }}
                        </h3>
                        <div class="chart-container line-chart">
                            <canvas id="reviewTrendChart"></canvas>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Baris 3: Top 10 Cafe & Top 5 Keyword --}}
            <div class="chart-grid" style="margin-top: 2rem;">
                {{-- TOP CAFE (HANYA MUNCUL DI "SEMUA" ATAU "CAFE") --}}
                @if($reportType === 'all' || $reportType === 'cafe')
                    <div class="chart-card {{ $reportType !== 'all' ? 'chart-grid-full' : '' }}">
                        <h3 class="chart-card-title"><i class="fas fa-trophy"></i> Top 10 Kafe Terpopuler</h3>
                        @if($topCafes->count())
                            <table class="table" style="margin: 0;">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Kafe</th>
                                        <th style="text-align:center">Review</th>
                                        <th style="text-align:center">Rating</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topCafes as $i => $cafe)
                                        <tr>
                                            <td>
                                                <span class="rank-badge {{ $i < 3 ? 'rank-' . ($i + 1) : 'rank-default' }}">{{ $i + 1 }}</span>
                                            </td>
                                            <td>
                                                <div style="display:flex; align-items:center; gap:0.75rem;">
                                                    @if($cafe->image)
                                                        <img src="{{ $cafe->image }}" alt="{{ $cafe->name }}" class="cafe-thumb">
                                                    @else
                                                        <div class="cafe-thumb" style="display:flex;align-items:center;justify-content:center;">
                                                            <i class="fas fa-store" style="color:var(--gray-400);font-size:0.75rem;"></i></div>
                                                    @endif
                                                    <div>
                                                        <div style="font-weight:600;color:var(--gray-800);">{{ $cafe->name }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="text-align:center; font-weight:600;">{{ $cafe->reviews_in_period }}</td>
                                            <td style="text-align:center;">
                                                <div
                                                    style="display:inline-flex;align-items:center;gap:0.25rem;color:#F59E0B;font-weight:700;">
                                                    <i class="fas fa-star" style="font-size:0.625rem;"></i>
                                                    {{ number_format($cafe->average_rating, 1) }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="empty-state">
                                <i class="fas fa-store-slash"></i>
                                Belum ada data kafe dalam periode ini
                            </div>
                        @endif
                    </div>
                @endif

                @if($reportType === 'all' || $reportType === 'filter')
                    <div class="chart-card {{ $reportType === 'filter' ? 'chart-grid-full' : '' }}">
                        <h3 class="chart-card-title"><i class="fas fa-keyboard"></i> Top 5 Kata Kunci Pencarian</h3>
                        @if($topSearches->count())
                            <div class="keyword-list">
                                @foreach($topSearches as $search)
                                    <div class="keyword-item">
                                        <div style="display:flex;align-items:center;gap:0.75rem;">
                                            <div
                                                style="width:28px;height:28px;border-radius:50%;background:var(--gray-200);display:flex;align-items:center;justify-content:center;">
                                                <i class="fas fa-hashtag" style="font-size:0.625rem;color:var(--gray-500);"></i>
                                            </div>
                                            <span class="keyword-text">{{ $search->keyword }}</span>
                                        </div>
                                        <span class="keyword-count">{{ $search->count }}x</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <i class="fas fa-search-minus"></i>
                                Belum ada data pencarian dalam periode ini
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div> {{-- End .report-content-area --}}
    @endif

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const primaryColor = '#4A342A';
            const primaryLight = '#6B4E3D';

            // ── Daily Login Chart (Minimalist Line) ─────────────────────────────
            new Chart(document.getElementById('dailyLoginChart'), {
                type: 'line',
                data: {
                    labels: @json($dateLabels),
                    datasets: [{
                        label: 'Pengguna Login',
                        data: @json($loginCounts),
                        borderColor: primaryColor,
                        backgroundColor: 'rgba(74, 52, 42, 0.05)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: primaryColor,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 1.5,
                        pointRadius: 2.5,
                        pointHoverRadius: 5,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#292524',
                            titleFont: { family: 'DM Sans' },
                            bodyFont: { family: 'DM Sans' },
                            padding: 12,
                            cornerRadius: 10,
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: 'DM Sans', size: 11 }, maxTicksLimit: 10 }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.04)' },
                            ticks: { font: { family: 'DM Sans', size: 11 }, stepSize: 1 }
                        }
                    }
                }
            });

            // ── Rating Donut Chart ───────────────────────────────────────────────
            const ratingData = @json($ratingDist);
            new Chart(document.getElementById('ratingDonutChart'), {
                type: 'doughnut',
                data: {
                    labels: ['1 Bintang', '2 Bintang', '3 Bintang', '4 Bintang', '5 Bintang'],
                    datasets: [{
                        data: Object.values(ratingData),
                        backgroundColor: [
                            '#EF4444',
                            '#F97316',
                            '#EAB308',
                            '#22C55E',
                            '#10B981',
                        ],
                        borderWidth: 3,
                        borderColor: '#fff',
                        hoverOffset: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 16,
                                usePointStyle: true,
                                pointStyleWidth: 10,
                                font: { family: 'DM Sans', size: 12 }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#292524',
                            titleFont: { family: 'DM Sans' },
                            bodyFont: { family: 'DM Sans' },
                            padding: 12,
                            cornerRadius: 10,
                            callbacks: {
                                label: function (ctx) {
                                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                    const pct = total ? ((ctx.raw / total) * 100).toFixed(1) : 0;
                                    return ` ${ctx.label}: ${ctx.raw} (${pct}%)`;
                                }
                            }
                        }
                    }
                }
            });

            // ── Review Trend Area Chart ──────────────────────────────────────────
            const trendData = @json($reviewTrend);
            new Chart(document.getElementById('reviewTrendChart'), {
                type: 'line', // Ganti ke line agar lebih terlihat sebagai "Trend"
                data: {
                    labels: trendData.map(d => d.label),
                    datasets: [{
                        label: 'Jumlah Review',
                        data: trendData.map(d => d.count),
                        borderColor: primaryColor,
                        backgroundColor: 'rgba(74, 52, 42, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: primaryColor,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 7,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#292524',
                            titleFont: { family: 'DM Sans' },
                            bodyFont: { family: 'DM Sans' },
                            padding: 12,
                            cornerRadius: 10,
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                font: { family: 'DM Sans', size: 10 },
                                maxRotation: 45,
                                minRotation: 45
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.04)' },
                            ticks: { font: { family: 'DM Sans', size: 11 }, stepSize: 1 }
                        }
                    }
                }
            });

            const hasActivity = {{ $hasActivity ? 'true' : 'false' }};

            if (!hasActivity) {
                // Buka modal filter agar admin bisa langsung ubah periode/jenis laporan
                setTimeout(() => {
                    toggleFilterModal();
                }, 500);
            }
        });

        // ── Fungsi Export Excel (CSV Format untuk raw data) (TC-062) ───────────
        // ── EKSPOR EXCEL MULTI-SHEET (TC-062.1) ────────────────────────────────
        window.exportExcel = function () {
            const wb = XLSX.utils.book_new();

            // 1. Sheet Ringkasan
            const summaryData = [
                ["LAPORAN RINGKASAN CAFEFINDER"],
                ["Periode", "{{ $period }}"],
                ["Tanggal Cetak", "{{ now()->format('d/m/Y H:i') }}"],
                [],
                ["Metrik", "Nilai"],
                ["Total User", "{{ $summary['total_users'] }}"],
                ["User Baru", "{{ $summary['new_users'] }}"],
                ["Total Kafe", "{{ $summary['total_cafes'] }}"],
                ["Rata-rata Rating", "{{ $summary['avg_rating'] }}"],
                ["Total Review", "{{ $summary['total_reviews'] }}"],
                ["Review Baru", "{{ $summary['new_reviews'] }}"]
            ];
            XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(summaryData), "Ringkasan");

            // 2. Sheet Aktivitas Login
            @if($reportType === 'all' || $reportType === 'pengguna')
                const loginData = [["Tanggal", "Jumlah Login"]];
                @foreach($dateLabels as $index => $label)
                    loginData.push(["{{ $label }}", {{ $loginCounts[$index] }}]);
                @endforeach
                XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(loginData), "Aktivitas Login");
            @endif

                // 3. Sheet Top Kafe
                @if($reportType === 'all' || $reportType === 'cafe')
                    const cafeData = [["Peringkat", "Nama Kafe", "Jumlah Review (Periode Ini)", "Rating Keseluruhan"]];
                    @foreach($topCafes as $index => $cafe)
                        cafeData.push([{{ $index + 1 }}, {!! json_encode($cafe->name, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}, {{ $cafe->reviews_in_period }}, {{ number_format($cafe->average_rating ?? 0, 1) }}]);
                    @endforeach
                    XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(cafeData), "Top Kafe");
                @endif

                // 4. Sheet Search Keywords
                @if($reportType === 'all' || $reportType === 'filter')
                    const searchData = [["Keyword", "Jumlah Pencarian"]];
                    @foreach($topSearches as $search)
                        searchData.push([{!! json_encode($search->keyword, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}, {{ $search->count }}]);
                    @endforeach
                    XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(searchData), "Keyword Populer");
                @endif

                // 5. Sheet Tren Review
                @if($reportType === 'all')
                    const trendData = [["Bulan", "Jumlah Review"]];
                    @foreach($reviewTrend as $trend)
                        trendData.push([{!! json_encode($trend['label'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}, {{ $trend['count'] }}]);
                    @endforeach
                    XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(trendData), "Tren Review");
                @endif

            // Simpan File
            XLSX.writeFile(wb, "Laporan_CafeFinder_{{ $period }}_{{ date('Ymd') }}.xlsx");
        }

        // ── MODAL HELPERS (TC-066.1) ──────────────────────────────────────────
        window.toggleFilterModal = function () {
            document.getElementById('filterModal').classList.toggle('active');
        }

        window.selectPeriod = function (p) {
            // Update Buttons
            document.querySelectorAll('.period-btn-alt').forEach(btn => {
                btn.classList.remove('active');
                if (btn.innerText.toLowerCase() === p || (p === 'daily' && btn.innerText === 'Harian') || (p === 'weekly' && btn.innerText === 'Mingguan') || (p === 'monthly' && btn.innerText === 'Bulanan') || (p === 'yearly' && btn.innerText === 'Tahunan')) {
                    btn.classList.add('active');
                }
            });

            // Update Hidden Input
            document.getElementById('altPeriodInput').value = p;

            // Toggle Fields
            document.getElementById('dateSelectGroup').style.display = (p === 'daily' ? 'block' : 'none');
            document.getElementById('monthYearGroup').style.display = (p === 'monthly' || p === 'yearly' ? 'block' : 'none');

            // Month group specifically for monthly
            const monthGrp = document.getElementById('monthSelectGroup');
            if (monthGrp) monthGrp.style.display = (p === 'monthly' ? 'block' : 'none');
        }
    </script>
@endpush