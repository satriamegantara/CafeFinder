@extends('layouts.app')

@section('title', 'Jelajahi Kafe - CafeFinder')

@push('styles')
<style>
/* Explore Page layout styling */
.explore-container {
    padding: 3.5rem 1.5rem;
}

.explore-layout {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 2.5rem;
}

/* Mobile Filter Toggle Button */
.mobile-filter-btn {
    display: none;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    width: 100%;
    background: var(--white);
    color: var(--coffee-dark);
    border: 1.5px solid rgba(74, 52, 42, 0.1);
    padding: 0.85rem 1.5rem;
    border-radius: 16px;
    font-weight: 700;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 4px 12px rgba(74, 52, 42, 0.02);
    margin-bottom: 1.5rem;
}

.mobile-filter-btn:hover {
    background: var(--latte-light);
    border-color: var(--primary);
}

.mobile-filter-btn.active {
    background: var(--coffee-dark);
    color: var(--white);
    border-color: var(--coffee-dark);
}

/* Sidebar filter styling */
.filter-sidebar {
    background: var(--white);
    border-radius: 28px;
    border: 1px solid rgba(74, 52, 42, 0.08);
    padding: 2rem;
    height: fit-content;
    max-height: calc(100vh - 130px);
    overflow-y: auto;
    box-shadow: 0 10px 30px rgba(74, 52, 42, 0.03);
    position: sticky;
    top: 110px;
    scrollbar-width: thin;
    scrollbar-color: rgba(74, 52, 42, 0.15) transparent;
}

.filter-sidebar::-webkit-scrollbar {
    width: 6px;
}

.filter-sidebar::-webkit-scrollbar-track {
    background: transparent;
}

.filter-sidebar::-webkit-scrollbar-thumb {
    background-color: rgba(74, 52, 42, 0.15);
    border-radius: 10px;
}

.filter-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(74, 52, 42, 0.06);
}

.filter-title {
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--coffee-dark);
    letter-spacing: -0.02em;
}

.filter-reset {
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--gray-400);
    text-decoration: underline;
    transition: color 0.2s;
}

.filter-reset:hover {
    color: var(--primary);
}

.filter-section {
    margin-bottom: 2.25rem;
}

.filter-section-title {
    font-size: 0.75rem;
    font-weight: 800;
    color: var(--gray-400);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 1.15rem;
}

.budget-selector {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.5rem;
}

.budget-btn {
    background: var(--white);
    border: 1.5px solid rgba(74, 52, 42, 0.1);
    border-radius: 10px;
    padding: 0.65rem 0.25rem;
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--coffee-dark);
    cursor: pointer;
    transition: all 0.2s;
    text-align: center;
}

.budget-btn:hover {
    border-color: var(--primary);
    background: rgba(74, 52, 42, 0.02);
}

.budget-btn.active {
    background: var(--coffee-dark);
    border-color: var(--coffee-dark);
    color: var(--white);
    box-shadow: 0 4px 10px rgba(37, 23, 16, 0.15);
}

/* Custom Checkbox */
.facility-checkbox-list {
    display: flex;
    flex-direction: column;
    gap: 0.85rem;
}

.facility-checkbox {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    font-size: 0.9375rem;
    color: var(--coffee-dark);
    font-weight: 600;
    transition: opacity 0.2s;
}

.facility-checkbox:hover {
    opacity: 0.85;
}

.facility-checkbox input {
    width: 20px;
    height: 20px;
    border-radius: 6px;
    accent-color: var(--primary);
    cursor: pointer;
}

/* Vibes Pills */
.vibes-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.vibe-pill {
    background: var(--white);
    border: 1.5px solid rgba(74, 52, 42, 0.1);
    padding: 0.55rem 1.15rem;
    border-radius: 50px;
    font-size: 0.8125rem;
    font-weight: 700;
    color: var(--coffee-dark);
    cursor: pointer;
    transition: all 0.2s;
}

.vibe-pill:hover {
    border-color: var(--primary);
    background: rgba(74, 52, 42, 0.02);
}

.vibe-pill.active {
    background: var(--coffee-dark);
    border-color: var(--coffee-dark);
    color: var(--white);
    box-shadow: 0 4px 10px rgba(37, 23, 16, 0.15);
}

/* Rating Slider/Steps */
.rating-steps {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.rating-slider {
    width: 100%;
    accent-color: var(--primary);
    cursor: pointer;
}

.rating-labels {
    display: flex;
    justify-content: space-between;
    font-size: 0.75rem;
    color: var(--gray-400);
    font-weight: 700;
}

/* Explore content styling */
.explore-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2.5rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.results-count {
    font-size: 1.65rem;
    font-weight: 800;
    color: var(--coffee-dark);
    letter-spacing: -0.02em;
}

.sort-select {
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    border: 1.5px solid rgba(74, 52, 42, 0.1);
    background: var(--white);
    font-size: 0.875rem;
    font-weight: 700;
    color: var(--coffee-dark);
    cursor: pointer;
    font-family: inherit;
    outline: none;
    box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    transition: all 0.2s;
}

.sort-select:focus {
    border-color: var(--primary);
}

/* Cafe Grid & Cards */
.explore-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}

@media (max-width: 1200px) {
    .explore-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 640px) {
    .explore-grid {
        grid-template-columns: 1fr;
    }
}

.cafe-card {
    background: var(--white);
    border-radius: 28px;
    overflow: hidden;
    border: 1px solid rgba(74, 52, 42, 0.05);
    display: flex;
    flex-direction: column;
    height: 100%;
    box-shadow: 0 10px 30px rgba(74, 52, 42, 0.03);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.cafe-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(74, 52, 42, 0.08);
    border-color: rgba(74, 52, 42, 0.12);
}

.cafe-card-image {
    position: relative;
    height: 210px;
    overflow: hidden;
    background: var(--gray-100);
}

.cafe-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.cafe-card:hover .cafe-card-image img {
    transform: scale(1.06);
}

.cafe-card-badge {
    position: absolute;
    top: 1.15rem;
    left: 1.15rem;
    padding: 0.45rem 0.95rem;
    background: var(--white);
    border-radius: 50px;
    font-weight: 800;
    font-size: 0.75rem;
    color: var(--coffee-dark);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.cafe-card-fav-btn {
    position: absolute;
    top: 1.15rem;
    right: 1.15rem;
    width: 38px;
    height: 38px;
    background: var(--white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: all 0.2s;
}

.cafe-card-fav-btn:hover {
    transform: scale(1.1);
}

.cafe-card-fav-btn.active i {
    color: var(--primary) !important;
}

.cafe-card-body {
    padding: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.cafe-card-location {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.8125rem;
    color: var(--gray-500);
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.cafe-card-title {
    font-size: 1.2rem;
    font-weight: 800;
    color: var(--coffee-dark);
    margin-bottom: 0.5rem;
    line-height: 1.35;
    letter-spacing: -0.01em;
}

.cafe-card-title a:hover {
    color: var(--primary);
}

.cafe-card-rating {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    margin-bottom: 1.15rem;
}

.cafe-card-rating i {
    color: var(--warning);
}

.cafe-card-rating span {
    font-weight: 700;
    color: var(--coffee-dark);
    font-size: 0.85rem;
}

.cafe-card-reviews {
    font-size: 0.75rem;
    color: var(--gray-400);
    font-weight: 500;
}

.cafe-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
    padding-top: 1rem;
    border-top: 1px solid rgba(74, 52, 42, 0.05);
    margin-top: auto;
}

.cafe-card-facilities {
    display: flex;
    gap: 0.35rem;
    flex-wrap: wrap;
}

.cafe-card-facility {
    padding: 0.35rem 0.65rem;
    background: rgba(74, 52, 42, 0.04);
    border-radius: 8px;
    font-size: 0.7rem;
    color: var(--coffee-dark);
    font-weight: 700;
    border: 1px solid rgba(74, 52, 42, 0.02);
    white-space: nowrap;
}

/* Refined filter dotted card helper */
.refine-help-card {
    border: 2px dashed rgba(74, 52, 42, 0.2);
    border-radius: 28px;
    padding: 2rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    min-height: 300px;
    background: transparent;
    transition: all 0.3s;
}

.refine-help-card:hover {
    border-color: var(--primary);
    background: rgba(74, 52, 42, 0.01);
}

.refine-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: rgba(74, 52, 42, 0.06);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
    margin-bottom: 1.25rem;
    position: relative;
}

.refine-icon i.fa-search {
    font-size: 1.15rem;
}

.refine-icon i.fa-times {
    font-size: 0.65rem;
    position: absolute;
    top: 14px;
    right: 14px;
}

.refine-title {
    font-size: 1.1rem;
    font-weight: 800;
    color: var(--coffee-dark);
    margin-bottom: 0.5rem;
}

.refine-desc {
    font-size: 0.85rem;
    color: var(--gray-500);
    line-height: 1.5;
}

/* Breadcrumbs */
.breadcrumbs {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8125rem;
    color: var(--gray-400);
    margin-bottom: 1.5rem;
    font-weight: 700;
}

.breadcrumbs a {
    color: var(--gray-500);
    transition: color 0.2s;
}

.breadcrumbs a:hover {
    color: var(--primary);
}

.breadcrumbs i {
    font-size: 0.65rem;
}

/* Auto recommendation banner */
.rec-banner {
    background: linear-gradient(135deg, rgba(74, 52, 42, 0.04) 0%, rgba(107, 78, 61, 0.08) 100%);
    border: 1.5px solid rgba(74, 52, 42, 0.1);
    border-radius: 28px;
    padding: 1.75rem;
    margin-bottom: 3rem;
    box-shadow: 0 8px 25px rgba(74, 52, 42, 0.03);
}

.rec-banner-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
    flex-wrap: wrap;
}

.rec-banner-badge {
    background: var(--primary);
    color: var(--white);
    font-size: 0.75rem;
    font-weight: 800;
    padding: 0.35rem 0.95rem;
    border-radius: 50px;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    box-shadow: 0 4px 10px rgba(74, 52, 42, 0.15);
}

.rec-item-card {
    background: var(--white);
    border-radius: 20px;
    padding: 1.15rem;
    border: 1px solid rgba(74, 52, 42, 0.08);
    display: flex;
    gap: 1.15rem;
    align-items: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    transition: all 0.3s;
}

.rec-item-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(74, 52, 42, 0.08);
    border-color: rgba(74, 52, 42, 0.15);
}

/* Category Quick Filter Pills */
.categories-wrapper {
    margin-bottom: 1.75rem;
}

.categories-scroll {
    display: flex;
    gap: 0.75rem;
    overflow-x: auto;
    padding: 0.25rem 0.25rem 0.75rem;
    scrollbar-width: thin;
}

.categories-scroll::-webkit-scrollbar {
    height: 4px;
}

.categories-scroll::-webkit-scrollbar-thumb {
    background: rgba(74, 52, 42, 0.2);
    border-radius: 9999px;
}

.category-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
    padding: 0.65rem 1.35rem;
    background: var(--white);
    border: 1.5px solid rgba(74, 52, 42, 0.08);
    border-radius: 9999px;
    font-weight: 700;
    font-size: 0.875rem;
    color: var(--coffee-dark);
    white-space: nowrap;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(74, 52, 42, 0.02);
    text-decoration: none;
}

.category-pill:hover {
    background: var(--coffee-dark);
    border-color: var(--coffee-dark);
    color: var(--white);
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(74, 52, 42, 0.16);
}

.category-pill i {
    font-size: 0.9rem;
}

.category-pill.active {
    background: var(--coffee-dark);
    color: var(--white);
    border-color: var(--coffee-dark);
    box-shadow: 0 6px 14px rgba(74, 52, 42, 0.18);
}

.category-pill.active:hover {
    background: var(--coffee-darker);
    border-color: var(--coffee-darker);
}

/* Custom Modern Pagination */
.custom-pagination {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--white);
    padding: 0.6rem;
    border-radius: 50px;
    border: 1px solid rgba(74, 52, 42, 0.08);
    box-shadow: 0 4px 20px rgba(74, 52, 42, 0.03);
}

.custom-pagination .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    color: var(--coffee-dark);
    font-weight: 700;
    font-size: 0.9375rem;
    text-decoration: none;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    background: transparent;
    border: 1px solid transparent;
    cursor: pointer;
}

.custom-pagination .page-link:hover {
    background: rgba(74, 52, 42, 0.05);
    color: var(--coffee-dark);
    transform: translateY(-2px);
    border-color: rgba(74, 52, 42, 0.1);
}

.custom-pagination .page-link.active {
    background: var(--coffee-dark);
    color: var(--white);
    border-color: var(--coffee-dark);
    box-shadow: 0 4px 12px rgba(74, 52, 42, 0.25);
}

.custom-pagination .page-link.disabled {
    color: var(--gray-300);
    cursor: not-allowed;
    pointer-events: none;
}

@media (max-width: 992px) {
    .explore-layout {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .mobile-filter-btn {
        display: flex;
    }
    
    .filter-sidebar {
        position: relative;
        top: 0 !important;
        max-height: 0;
        overflow: hidden;
        opacity: 0;
        padding: 0 2rem;
        margin-bottom: 0;
        border: none;
        box-shadow: none;
        transition: max-height 0.35s ease-out, opacity 0.3s ease, margin 0.3s ease, padding 0.3s ease;
    }
    
    .filter-sidebar.show {
        max-height: 2000px;
        opacity: 1;
        padding: 2rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(74, 52, 42, 0.08);
        box-shadow: 0 10px 30px rgba(74, 52, 42, 0.03);
        overflow-y: visible;
    }
}
</style>
@endpush

@section('content')
<div class="container explore-container">
    
    {{-- Breadcrumbs --}}
    <div class="breadcrumbs">
        <a href="{{ route('home') }}">Beranda</a>
        <i class="fas fa-chevron-right"></i>
        <span>Hasil Pencarian</span>
    </div>

    {{-- Auto Recommendations Row (FR-003) --}}
    @if(isset($recommendedCafes) && $recommendedCafes->count() > 0)
    <div class="rec-banner fade-in">
        <div class="rec-banner-header">
            <span class="rec-banner-badge">
                <i class="fas fa-magic"></i>
                Rekomendasi Cafe Otomatis
            </span>
            <span style="font-size: 0.9375rem; font-weight: 700; color: var(--coffee-dark);">Kafe teratas yang dicocokkan khusus untuk Anda:</span>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
            @foreach($recommendedCafes as $recCafe)
            <div class="rec-item-card">
                <div style="width: 85px; height: 70px; border-radius: 14px; overflow: hidden; background: var(--gray-100); flex-shrink: 0;">
                    <img src="{{ $recCafe->image ?? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=200' }}" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div style="flex:1; min-width:0;">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 0.15rem;">
                        <h4 style="font-size: 1rem; font-weight:800; color:var(--coffee-dark); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-right: 0.5rem; letter-spacing: -0.01em;">
                            <a href="{{ route('cafes.show', $recCafe) }}" style="color:inherit;">{{ $recCafe->name }}</a>
                        </h4>
                        <span style="font-size: 0.6875rem; font-weight:800; background:#E6FDF4; color:#047857; padding: 0.15rem 0.45rem; border-radius: 5px; flex-shrink:0;">
                            {{ $recCafe->score_relevance ?? 85 }}%
                        </span>
                    </div>
                    <p style="font-size: 0.78rem; color:var(--gray-500); display:flex; align-items:center; gap:0.25rem; margin-bottom: 0.35rem; font-weight: 500;">
                        <i class="fas fa-map-marker-alt" style="font-size: 0.725rem;"></i> {{ $recCafe->city }}
                    </p>
                    <div style="display:flex; align-items:center; gap:0.35rem; font-size:0.8rem;">
                        <i class="fas fa-star" style="color:var(--warning);"></i>
                        <strong style="color:var(--coffee-dark); font-weight: 700;">{{ number_format($recCafe->average_rating, 1) }}</strong>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="explore-layout">
        <!-- Mobile Filter Toggle Button -->
        <button type="button" class="mobile-filter-btn" onclick="toggleMobileFilters()">
            <i class="fas fa-filter"></i> <span>Tampilkan Filter</span>
        </button>

        {{-- Left: Sidebar Filter --}}
        <aside class="filter-sidebar">
            <form id="filterForm" action="{{ route('cafes.index') }}" method="GET">
                {{-- Search query hidden if searched --}}
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <div class="filter-header">
                    <span class="filter-title">Filter</span>
                    <a href="{{ route('cafes.index') }}" class="filter-reset">Reset</a>
                </div>

                {{-- KOTA --}}
                <div class="filter-section">
                    <h4 class="filter-section-title">Kota</h4>
                    <div class="facility-checkbox-list">
                        <label class="facility-checkbox">
                            <input type="checkbox" name="cities[]" value="Purwokerto" 
                                   {{ is_array(request('cities')) && in_array('Purwokerto', request('cities')) ? 'checked' : '' }}
                                   onchange="submitFilterForm()">
                            Purwokerto
                        </label>
                        <label class="facility-checkbox">
                            <input type="checkbox" name="cities[]" value="Purbalingga"
                                   {{ is_array(request('cities')) && in_array('Purbalingga', request('cities')) ? 'checked' : '' }}
                                   onchange="submitFilterForm()">
                            Purbalingga
                        </label>
                    </div>
                </div>

                {{-- ANGGARAN --}}
                <div class="filter-section">
                    <h4 class="filter-section-title">Anggaran</h4>
                    <div class="budget-selector">
                        <input type="hidden" name="price_range" id="priceRangeInput" value="{{ request('price_range') }}">
                        <button type="button" class="budget-btn {{ request('price_range') === '$' ? 'active' : '' }}" onclick="selectBudget('$')">Rp. 10rb - 25rb</button>
                        <button type="button" class="budget-btn {{ request('price_range') === '$$' ? 'active' : '' }}" onclick="selectBudget('$$')">Rp. 25rb - 50rb</button>
                        <button type="button" class="budget-btn {{ request('price_range') === '$$$' ? 'active' : '' }}" onclick="selectBudget('$$$')">Rp. 50rb - 100rb</button>
                        <button type="button" class="budget-btn {{ request('price_range') === '$$$$' ? 'active' : '' }}" onclick="selectBudget('$$$$')">> Rp. 100rb</button>
                    </div>
                </div>

                {{-- STATUS OPERASIONAL --}}
                <div class="filter-section">
                    <h4 class="filter-section-title">Status</h4>
                    <div class="facility-checkbox-list">
                        <label class="facility-checkbox">
                            <input type="checkbox" name="open_now" value="1" 
                                   {{ request('open_now') === '1' ? 'checked' : '' }}
                                   onchange="submitFilterForm()">
                            <strong>Buka Sekarang</strong>
                        </label>
                    </div>
                </div>

                {{-- JAM OPERASIONAL (KATEGORI JADWAL) --}}
                <div class="filter-section">
                    <h4 class="filter-section-title">Karakteristik Jadwal</h4>
                    <div class="facility-checkbox-list">
                        <label class="facility-checkbox">
                            <input type="checkbox" name="operational_hours[]" value="open_24" 
                                   {{ is_array(request('operational_hours')) && in_array('open_24', request('operational_hours')) ? 'checked' : '' }}
                                   onchange="submitFilterForm()">
                            Buka 24 Jam
                        </label>
                        <label class="facility-checkbox">
                            <input type="checkbox" name="operational_hours[]" value="open_early" 
                                   {{ is_array(request('operational_hours')) && in_array('open_early', request('operational_hours')) ? 'checked' : '' }}
                                   onchange="submitFilterForm()">
                            Buka Lebih Awal (Pagi)
                        </label>
                        <label class="facility-checkbox">
                            <input type="checkbox" name="operational_hours[]" value="close_late" 
                                   {{ is_array(request('operational_hours')) && in_array('close_late', request('operational_hours')) ? 'checked' : '' }}
                                   onchange="submitFilterForm()">
                            Tutup Larut Malam
                        </label>
                    </div>
                </div>

                {{-- FASILITAS --}}
                <div class="filter-section">
                    <h4 class="filter-section-title">Fasilitas</h4>
                    <div class="facility-checkbox-list">
                        @foreach($facilities ?? [] as $facility)
                            <label class="facility-checkbox">
                                <input type="checkbox" name="facilities[]" value="{{ $facility->id }}"
                                       {{ is_array(request('facilities')) && in_array($facility->id, request('facilities')) ? 'checked' : '' }}
                                       onchange="submitFilterForm()">
                                {{ $facility->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- VIBE --}}
                <div class="filter-section">
                    <h4 class="filter-section-title">Vibe</h4>
                    <div class="vibes-pills">
                        <input type="hidden" name="vibes[]" id="vibeInput" value="{{ is_array(request('vibes')) ? request('vibes')[0] ?? '' : '' }}">
                        @php
                            $selectedVibe = is_array(request('vibes')) ? request('vibes')[0] ?? '' : '';
                        @endphp
                        <button type="button" class="vibe-pill {{ $selectedVibe === 'Work-friendly' ? 'active' : '' }}" onclick="selectVibe('Work-friendly')">Work-friendly</button>
                        <button type="button" class="vibe-pill {{ $selectedVibe === 'Aesthetic' ? 'active' : '' }}" onclick="selectVibe('Aesthetic')">Aesthetic</button>
                        <button type="button" class="vibe-pill {{ $selectedVibe === 'Cozy' ? 'active' : '' }}" onclick="selectVibe('Cozy')">Cozy</button>
                        <button type="button" class="vibe-pill {{ $selectedVibe === 'Minimalist' ? 'active' : '' }}" onclick="selectVibe('Minimalist')">Minimalist</button>
                    </div>
                </div>

                {{-- RATING MINIMUM --}}
                <div class="filter-section" style="margin-bottom: 0;">
                    <h4 class="filter-section-title">Rating Minimum</h4>
                    <div class="rating-steps">
                        <input type="range" name="min_rating" min="1.0" max="5.0" step="1.0" 
                                value="{{ request('min_rating', '1.0') }}" class="rating-slider" onchange="submitFilterForm()">
                        <div class="rating-labels">
                            <span>1.0</span>
                            <span>3.0</span>
                            <span>5.0</span>
                        </div>
                    </div>
                </div>

                {{-- Hidden input for sort --}}
                <input type="hidden" name="sort" id="sortInput" value="{{ request('sort', 'latest') }}">
            </form>
        </aside>

        {{-- Right: Content --}}
        <main>
            <div class="explore-header">
                <h2 class="results-count">
                    @php
                        $cityNames = is_array(request('cities')) ? implode(' & ', request('cities')) : 'Purwokerto & Purbalingga';
                    @endphp
                    Menampilkan {{ $totalCafes }} Kafe di {{ $cityNames }}
                </h2>
                
                <select class="sort-select" onchange="applySort(this.value)">
                    <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                    <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Urutkan: Terpopuler</option>
                    <option value="reviews" {{ request('sort') === 'reviews' ? 'selected' : '' }}>Urutkan: Ulasan Terbanyak</option>
                    <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Urutkan: Harga Termurah</option>
                    <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Urutkan: Harga Termahal</option>
                </select>
            </div>

            <div class="explore-grid">
                @forelse($cafes as $cafe)
                <div class="cafe-card">
                    <div class="cafe-card-image" onclick="window.location.href='{{ route('cafes.show', $cafe) }}'" style="cursor: pointer;">
                        <img src="{{ $cafe->image ?? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600' }}" alt="{{ $cafe->name }}">
                        <div class="cafe-card-badge">{{ $cafe->formatted_price_range }}</div>
                        
                        @auth
                        <button class="cafe-card-fav-btn {{ Auth::user()->favoriteCafes->contains($cafe->id) ? 'active' : '' }}" onclick="event.stopPropagation(); toggleFavorite(this, {{ $cafe->id }})">
                            <i class="{{ Auth::user()->favoriteCafes->contains($cafe->id) ? 'fas' : 'far' }} fa-bookmark"></i>
                        </button>
                        @else
                        <button class="cafe-card-fav-btn" onclick="event.stopPropagation(); promptLogin()">
                            <i class="far fa-bookmark"></i>
                        </button>
                        @endauth
                    </div>
                    <div class="cafe-card-body" onclick="window.location.href='{{ route('cafes.show', $cafe) }}'" style="cursor: pointer;">
                        <div class="cafe-card-location">
                            <i class="fas fa-map-marker-alt" style="font-size: 0.725rem;"></i>
                            {{ $cafe->address }}, {{ $cafe->city }}
                        </div>
                        <h3 class="cafe-card-title">
                            <a href="{{ route('cafes.show', $cafe) }}">{{ $cafe->name }}</a>
                        </h3>
                        <div class="cafe-card-rating">
                            <i class="fas fa-star"></i>
                            <span>{{ number_format($cafe->average_rating, 1) }}</span>
                            <span class="cafe-card-reviews">({{ $cafe->review_count }} ulasan)</span>
                        </div>
                        <div class="cafe-card-footer">
                            <div class="cafe-card-facilities">
                                @foreach($cafe->facilities->take(2) as $fac)
                                    <span class="cafe-card-facility" title="{{ $fac->name }}">{{ $fac->name }}</span>
                                @endforeach
                            </div>
                            <div style="font-size: 0.7rem; font-weight: 700; color: var(--primary); background: rgba(74, 52, 42, 0.08); padding: 0.35rem 0.65rem; border-radius: 8px; border: 1px solid rgba(74, 52, 42, 0.05); white-space: nowrap;">
                                {{ $cafe->vibe_array[0] ?? 'Cafe' }}
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div style="grid-column: span 3; text-align: center; padding: 4rem 1.5rem; color: var(--gray-400);">
                    <i class="fas fa-search-minus" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                    <p style="font-size: 1.125rem; font-weight: 600; color: var(--coffee-dark);">Tidak ada kafe yang sesuai filter</p>
                    <p style="font-size: 0.875rem; margin-top: 0.25rem;">Coba atur ulang atau reset filter pencarian Anda.</p>
                </div>
                @endforelse

                {{-- Refine help card display at the end of results if we have matches --}}
                @if($cafes->count() > 0)
                <div class="refine-help-card">
                    <div class="refine-icon">
                        <i class="fas fa-search"></i>
                        <i class="fas fa-times" style="color: var(--white); font-size: 0.55rem; top: 12px; right: 12px;"></i>
                    </div>
                    <h3 class="refine-title">Belum menemukan yang pas?</h3>
                    <p class="refine-desc">Coba ganti filter pencarianmu untuk melihat kafe lain.</p>
                </div>
                @endif
            </div>

            {{-- Pagination --}}
            <div style="margin-top: 4.5rem; display: flex; justify-content: center;">
                @if ($cafes->hasPages())
                    <div class="custom-pagination">
                        {{-- Previous Page Link --}}
                        @if ($cafes->onFirstPage())
                            <span class="page-link disabled"><i class="fas fa-chevron-left"></i></span>
                        @else
                            <a href="{{ $cafes->previousPageUrl() }}" class="page-link"><i class="fas fa-chevron-left"></i></a>
                        @endif

                        {{-- Pagination Elements --}}
                        @for ($page = 1; $page <= $cafes->lastPage(); $page++)
                            @if ($page == $cafes->currentPage())
                                <span class="page-link active">{{ $page }}</span>
                            @else
                                <a href="{{ $cafes->url($page) }}" class="page-link">{{ $page }}</a>
                            @endif
                        @endfor

                        {{-- Next Page Link --}}
                        @if ($cafes->hasMorePages())
                            <a href="{{ $cafes->nextPageUrl() }}" class="page-link"><i class="fas fa-chevron-right"></i></a>
                        @else
                            <span class="page-link disabled"><i class="fas fa-chevron-right"></i></span>
                        @endif
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function submitFilterForm(url = null) {
        const form = document.getElementById('filterForm');
        
        let fetchUrl = url;
        if (!fetchUrl) {
            const formData = new FormData(form);
            const params = new URLSearchParams();
            
            for (const [key, value] of formData.entries()) {
                if (value !== '') {
                    params.append(key, value);
                }
            }
            fetchUrl = `${form.action}?${params.toString()}`;
        }
        
        // Simpan posisi scroll window dan sidebar sebelum update
        sessionStorage.setItem('filterScrollY', window.scrollY);
        const sidebar = document.querySelector('.filter-sidebar');
        if (sidebar) {
            sessionStorage.setItem('sidebarScrollTop', sidebar.scrollTop);
        }
        
        // Show loading state by dimming the main content
        const mainContent = document.querySelector('main');
        if (mainContent) mainContent.style.opacity = '0.5';
        
        fetch(fetchUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            const currentMain = document.querySelector('main');
            const newMain = doc.querySelector('main');
            
            if (currentMain && newMain) {
                currentMain.innerHTML = newMain.innerHTML;
                currentMain.style.opacity = '1'; // Restore opacity
                bindPaginationAjax(); // Rebind pagination links
            }
            
            // Update URL
            window.history.pushState({}, '', fetchUrl);
            
            // Kembalikan posisi scroll window dan sidebar setelah AJAX update selesai
            const scrollY = sessionStorage.getItem('filterScrollY');
            if (scrollY) {
                window.scrollTo(0, parseInt(scrollY));
            }
            const sidebarScroll = sessionStorage.getItem('sidebarScrollTop');
            const sidebarEl = document.querySelector('.filter-sidebar');
            if (sidebarScroll && sidebarEl) {
                sidebarEl.scrollTop = parseInt(sidebarScroll);
            }
        })
        .catch(error => {
            console.error('AJAX Filter Error:', error);
            // Fallback to normal submit
            if (!url) form.submit();
            else window.location.href = url;
        });
    }

    function selectBudget(priceRange) {
        const input = document.getElementById('priceRangeInput');
        const btns = document.querySelectorAll('.budget-btn');
        
        if (input.value === priceRange) {
            input.value = ''; // toggle off
        } else {
            input.value = priceRange;
        }
        
        // Update active classes manually
        btns.forEach(btn => {
            if (input.value !== '' && btn.getAttribute('onclick').includes("'" + input.value + "'")) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
        
        submitFilterForm();
    }

    function selectVibe(vibe) {
        const input = document.getElementById('vibeInput');
        const pills = document.querySelectorAll('.vibe-pill');
        
        if (input.value === vibe) {
            input.value = ''; // toggle off
        } else {
            input.value = vibe;
        }
        
        // Update active classes manually
        pills.forEach(pill => {
            if (input.value !== '' && pill.getAttribute('onclick').includes("'" + input.value + "'")) {
                pill.classList.add('active');
            } else {
                pill.classList.remove('active');
            }
        });
        
        submitFilterForm();
    }

    function applySort(sortVal) {
        document.getElementById('sortInput').value = sortVal;
        submitFilterForm();
    }
    
    function bindPaginationAjax() {
        const pageLinks = document.querySelectorAll('.custom-pagination .page-link:not(.disabled):not(.active)');
        pageLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                submitFilterForm(this.href);
            });
        });
    }
    
    document.addEventListener('DOMContentLoaded', () => {
        bindPaginationAjax();
        
        // Kembalikan posisi scroll window dan sidebar jika halaman di-reload penuh
        const scrollY = sessionStorage.getItem('filterScrollY');
        if (scrollY) {
            window.scrollTo(0, parseInt(scrollY));
            sessionStorage.removeItem('filterScrollY');
        }
        const sidebarScroll = sessionStorage.getItem('sidebarScrollTop');
        if (sidebarScroll) {
            const sidebarEl = document.querySelector('.filter-sidebar');
            if (sidebarEl) {
                sidebarEl.scrollTop = parseInt(sidebarScroll);
            }
            sessionStorage.removeItem('sidebarScrollTop');
        }
        
        // Also handle back/forward buttons
        window.addEventListener('popstate', () => {
            window.location.reload();
        });
    });

    // AJAX Bookmark Favorites
    function toggleFavorite(button, cafeId) {
        button.disabled = true;
        fetch(`/cafes/${cafeId}/favorite`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (response.status === 401) {
                window.location.href = "{{ route('login') }}";
                return;
            }
            return response.json();
        })
        .then(data => {
            if (data) {
                const icon = button.querySelector('i');
                if (data.active) {
                    button.classList.add('active');
                    icon.className = 'fas fa-bookmark';
                } else {
                    button.classList.remove('active');
                    icon.className = 'far fa-bookmark';
                }
            }
        })
        .catch(err => console.error(err))
        .finally(() => {
            button.disabled = false;
        });
    }

    function promptLogin() {
        if (confirm('Anda perlu masuk (login) terlebih dahulu untuk membookmark kafe ke wishlist. Ingin login sekarang?')) {
            window.location.href = "{{ route('login') }}";
        }
    }

    function toggleMobileFilters() {
        const sidebar = document.querySelector('.filter-sidebar');
        const btn = document.querySelector('.mobile-filter-btn');
        const btnText = btn.querySelector('span');
        const btnIcon = btn.querySelector('i');
        
        sidebar.classList.toggle('show');
        btn.classList.toggle('active');
        
        if (sidebar.classList.contains('show')) {
            btnText.textContent = 'Sembunyikan Filter';
            btnIcon.className = 'fas fa-times';
        } else {
            btnText.textContent = 'Tampilkan Filter';
            btnIcon.className = 'fas fa-filter';
        }
    }
</script>
@endpush