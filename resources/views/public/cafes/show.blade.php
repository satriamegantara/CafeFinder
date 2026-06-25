@extends('layouts.app')

@section('title', $cafe->name . ' - CafeFinder')

@push('styles')
    <style>
        /* Detail Page base overrides */
        body {
            background-color: var(--bg-cream);
        }

        .detail-container {
            padding: 3rem 0;
        }

        /* Breadcrumbs & Header Actions */
        .detail-header-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .breadcrumbs-nav {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .breadcrumbs-nav a {
            color: var(--gray-500);
            transition: color 0.2s;
        }

        .breadcrumbs-nav a:hover {
            color: var(--primary);
        }

        .breadcrumbs-nav i {
            font-size: 0.65rem;
            color: var(--gray-400);
        }

        .header-title-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .detail-title-block h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--coffee-dark);
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .verified-badge {
            background: rgba(74, 52, 42, 0.05);
            border: 1px solid rgba(74, 52, 42, 0.1);
            color: var(--primary);
            font-size: 0.725rem;
            font-weight: 800;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            text-transform: uppercase;
        }

        .detail-meta-line {
            display: flex;
            align-items: center;
            gap: 1.15rem;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gray-500);
            flex-wrap: wrap;
        }

        .detail-meta-line i {
            color: var(--warning);
        }

        .action-buttons {
            display: flex;
            gap: 0.75rem;
        }

        .action-btn {
            background: var(--white);
            border: 1.5px solid rgba(74, 52, 42, 0.1);
            border-radius: 50px;
            padding: 0.65rem 1.35rem;
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--coffee-dark);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .action-btn:hover {
            border-color: var(--primary);
            background: rgba(74, 52, 42, 0.02);
        }

        .action-btn.active {
            background: var(--coffee-dark);
            border-color: var(--coffee-dark);
            color: var(--white);
        }

        @media (max-width: 640px) {
            .header-title-section {
                flex-direction: column;
                align-items: stretch;
            }

            .detail-title-block h1 {
                font-size: 1.85rem !important;
                line-height: 1.2;
            }

            .action-buttons {
                width: 100%;
                display: flex !important;
                gap: 0.5rem;
            }

            .action-buttons .action-btn {
                flex: 1;
                justify-content: center;
                padding: 0.75rem 0.5rem !important;
                font-size: 0.8rem;
            }
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            grid-template-rows: 1fr 1fr;
            gap: 1rem;
            height: 420px;
            margin-bottom: 3.5rem;
        }

        @media (max-width: 992px) {
            .gallery-grid {
                grid-template-columns: 1fr 1fr;
                height: 350px;
            }

            .gallery-secondary-2 {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .gallery-grid {
                grid-template-columns: 1fr;
                grid-template-rows: 250px 180px;
                height: auto;
            }

            .gallery-secondary-1,
            .gallery-tertiary {
                display: none;
            }
        }

        .gallery-item {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(74, 52, 42, 0.04);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .gallery-item:hover img {
            transform: scale(1.04);
        }

        .gallery-main {
            grid-column: 1 / 2;
            grid-row: 1 / 3;
        }

        .gallery-secondary-1 {
            grid-column: 2 / 3;
            grid-row: 1 / 2;
        }

        .gallery-secondary-2 {
            grid-column: 3 / 4;
            grid-row: 1 / 2;
        }

        .gallery-tertiary {
            grid-column: 2 / 4;
            grid-row: 2 / 3;
        }

        .gallery-btn-overlay {
            position: absolute;
            bottom: 1.15rem;
            right: 1.15rem;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border: none;
            border-radius: 50px;
            padding: 0.65rem 1.15rem;
            font-size: 0.8125rem;
            font-weight: 800;
            color: var(--coffee-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: all 0.2s;
        }

        .gallery-btn-overlay:hover {
            background: var(--white);
            transform: scale(1.03);
        }

        /* Two Column Layout */
        .detail-layout {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 3rem;
        }

        @media (max-width: 992px) {
            .detail-layout {
                grid-template-columns: 1fr;
                gap: 3rem;
            }
        }

        .detail-section {
            margin-bottom: 3.5rem;
        }

        .detail-section-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--coffee-dark);
            margin-bottom: 1.5rem;
            letter-spacing: -0.01em;
        }

        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-bottom: 3.5rem;
        }

        @media (max-width: 480px) {
            .stats-row {
                grid-template-columns: 1fr;
            }
        }

        .stat-card {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid rgba(74, 52, 42, 0.06);
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 8px 24px rgba(74, 52, 42, 0.02);
        }

        .stat-card-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--coffee-dark);
            margin-bottom: 0.25rem;
        }

        .stat-card-label {
            font-size: 0.875rem;
            color: var(--gray-400);
            font-weight: 700;
        }

        /* Facilities Cards */
        .facilities-flex {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 1rem;
        }

        .facility-card {
            background: var(--white);
            border: 1px solid rgba(74, 52, 42, 0.06);
            border-radius: 20px;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            box-shadow: 0 4px 15px rgba(74, 52, 42, 0.01);
        }

        .facility-card i {
            width: 38px;
            height: 38px;
            background: rgba(74, 52, 42, 0.05);
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
        }

        .facility-card-name {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--coffee-dark);
        }

        /* Review layout list */
        .review-header-block {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.75rem;
        }

        .write-review-link {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: opacity 0.2s;
            text-decoration: underline;
        }

        .write-review-link:hover {
            opacity: 0.8;
        }

        .review-card {
            background: var(--white);
            border-radius: 24px;
            border: 1px solid rgba(74, 52, 42, 0.06);
            padding: 1.75rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 24px rgba(74, 52, 42, 0.01);
        }

        .review-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
        }

        .review-card-user {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .review-card-avatar {
            width: 46px;
            height: 46px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1rem;
            box-shadow: 0 4px 10px rgba(74, 52, 42, 0.15);
        }

        .review-card-name {
            font-weight: 800;
            color: var(--coffee-dark);
            font-size: 0.95rem;
        }

        .review-card-date {
            font-size: 0.78rem;
            color: var(--gray-400);
            margin-top: 0.15rem;
            font-weight: 500;
        }

        .review-card-stars {
            display: flex;
            gap: 0.2rem;
            color: var(--warning);
        }

        .review-card-comment {
            font-size: 0.9375rem;
            color: var(--gray-600);
            line-height: 1.65;
            margin-bottom: 1.25rem;
        }

        .review-attachments {
            display: flex;
            gap: 0.75rem;
        }

        .review-attachment-img {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            overflow: hidden;
            background: var(--gray-100);
            cursor: pointer;
        }

        .review-attachment-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Sidebar Styles */
        .sidebar-wrapper {
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
        }

        /* Recommendation Menu Card */
        .recommend-card {
            background: var(--coffee-dark);
            color: var(--white);
            border-radius: 32px;
            padding: 2.25rem;
            box-shadow: 0 20px 48px rgba(37, 23, 16, 0.18);
            position: relative;
            overflow: hidden;
        }

        .recommend-card::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -20%;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.06) 0%, transparent 70%);
            border-radius: 50%;
        }

        .rec-title-card {
            font-size: 0.75rem;
            font-weight: 800;
            color: var(--secondary);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 0.5rem;
        }

        .rec-drink-name {
            color: var(--white);
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
        }

        .rec-drink-desc {
            font-size: 0.875rem;
            opacity: 0.85;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .rec-price-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 1.5rem;
            margin-bottom: 1.75rem;
        }

        .rec-price-label {
            font-size: 0.8rem;
            opacity: 0.7;
        }

        .rec-price-value {
            font-size: 1.25rem;
            font-weight: 800;
        }

        .rec-menu-btn {
            background: var(--white);
            color: var(--coffee-dark);
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            font-weight: 800;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .rec-menu-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        }

        .rec-info-item {
            display: flex;
            gap: 0.85rem;
            margin-bottom: 1.15rem;
            align-items: flex-start;
        }

        .rec-info-item:last-child {
            margin-bottom: 0;
        }

        .rec-info-item i {
            color: var(--secondary);
            font-size: 1.05rem;
            margin-top: 0.15rem;
        }

        .rec-info-item div {
            font-size: 0.875rem;
            line-height: 1.5;
        }

        /* Map Card */
        .map-card {
            background: var(--white);
            border-radius: 32px;
            border: 1px solid rgba(74, 52, 42, 0.06);
            padding: 1.75rem;
            box-shadow: 0 10px 30px rgba(74, 52, 42, 0.03);
        }

        .map-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--coffee-dark);
            margin-bottom: 1.25rem;
        }

        .map-iframe-wrapper {
            position: relative;
            height: 220px;
            border-radius: 20px;
            margin-bottom: 1.25rem;
            overflow: hidden;
            border: 1px solid rgba(74, 52, 42, 0.06);
            background: var(--gray-50);
        }

        .map-iframe-wrapper iframe {
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
        }

        .map-address {
            font-size: 0.875rem;
            color: var(--gray-600);
            line-height: 1.5;
            margin-bottom: 1.25rem;
        }

        .directions-link {
            font-weight: 800;
            color: var(--primary);
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: opacity 0.2s;
        }

        .directions-link:hover {
            opacity: 0.8;
        }

        /* Star Rating Input */
        .star-rating i {
            cursor: pointer;
            font-size: 1.75rem;
            color: var(--gray-300);
            transition: all 0.2s;
        }

        .star-rating i.active,
        .star-rating i:hover {
            color: var(--warning);
            transform: scale(1.1);
        }

        /* Elegant Menu Modal Styles */
        .menu-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(37, 23, 16, 0.4);
            backdrop-filter: blur(8px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .menu-modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .menu-modal-content {
            background: var(--white);
            width: 90%;
            max-width: 650px;
            max-height: 85vh;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            transform: translateY(20px) scale(0.95);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .menu-modal-overlay.active .menu-modal-content {
            transform: translateY(0) scale(1);
        }

        .menu-modal-header {
            padding: 1.75rem 2rem 1.25rem;
            border-bottom: 1px solid rgba(74, 52, 42, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }

        .menu-modal-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--coffee-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0;
        }

        .menu-modal-close {
            background: rgba(74, 52, 42, 0.05);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-600);
            cursor: pointer;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .menu-modal-close:hover {
            background: rgba(74, 52, 42, 0.1);
            color: var(--danger);
            transform: rotate(90deg);
        }

        .menu-modal-tabs {
            display: flex;
            gap: 0.5rem;
            padding: 1rem 2rem;
            overflow-x: auto;
            border-bottom: 1px solid rgba(74, 52, 42, 0.05);
            scrollbar-width: none;
            flex-shrink: 0;
        }

        .menu-modal-tabs::-webkit-scrollbar {
            display: none;
        }

        .menu-tab-btn {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            border: 1px solid rgba(74, 52, 42, 0.1);
            background: transparent;
            color: var(--gray-600);
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s;
        }

        .menu-tab-btn.active {
            background: var(--coffee-dark);
            color: var(--white);
            border-color: var(--coffee-dark);
        }

        .menu-modal-body {
            padding: 1.5rem 2rem;
            overflow-y: auto;
            flex: 1;
        }

        .menu-item-card {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 1.25rem;
            border: 1px solid rgba(74, 52, 42, 0.08);
            border-radius: 16px;
            margin-bottom: 1rem;
            transition: all 0.2s;
        }

        .menu-item-card:hover {
            border-color: rgba(74, 52, 42, 0.2);
            box-shadow: 0 4px 12px rgba(74, 52, 42, 0.03);
        }

        .menu-item-info {
            flex: 1;
            padding-right: 1.5rem;
        }

        .menu-item-name {
            font-weight: 800;
            font-size: 1rem;
            color: var(--gray-800);
            margin: 0 0 0.35rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .menu-item-desc {
            font-size: 0.85rem;
            color: var(--gray-500);
            margin: 0 0 0.75rem 0;
            line-height: 1.5;
        }

        .menu-item-price {
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--primary);
        }

        .menu-item-unavailable {
            opacity: 0.5;
        }

        /* Menu photo carousel styles */
        .menu-carousel {
            position: relative;
            margin-bottom: 1.5rem;
            overflow: hidden;
            border-radius: 16px;
            border: 1px solid rgba(74, 52, 42, 0.08);
            background: var(--gray-100);
        }

        .menu-carousel.track {
            display: flex;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
        }

        .menu-carousel.slide {
            min-width: 100%;
            flex-shrink: 0;
            position: relative;
        }

        .menu-carousel.slide img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            display: block;
        }

        .menu-carousel-slide-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(37, 23, 16, 0.85) 0%, transparent 100%);
            padding: 2rem 1.25rem 1.25rem;
            color: var(--white);
        }

        .menu-carousel-slide-name {
            font-size: 1.1rem;
            font-weight: 800;
            margin: 0 0 0.25rem 0;
            color: var(--white);
        }

        .menu-carousel-slide-price {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0 0 0.35rem 0;
        }

        .menu-carousel-slide-desc {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.85);
            margin: 0;
            line-height: 1.4;
        }

        .menu-carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, 0.9);
            color: var(--coffee-dark);
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            z-index: 2;
        }

        .menu-carousel-nav:hover {
            background: var(--white);
            transform: translateY(-50%) scale(1.05);
        }

        .menu-carousel-nav.prev {
            left: 0.75rem;
        }

        .menu-carousel-nav.next {
            right: 0.75rem;
        }

        .menu-carousel-dots {
            display: flex;
            justify-content: center;
            gap: 0.4rem;
            padding: 1rem 0 0;
        }

        .menu-carousel-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(74, 52, 42, 0.15);
            transition: all 0.3s;
            cursor: pointer;
        }

        .menu-carousel-dot.active {
            background: var(--primary);
            width: 22px;
            border-radius: 4px;
        }

        .menu-carousel-unavailable {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            background: rgba(239, 68, 68, 0.9);
            color: var(--white);
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.3rem 0.75rem;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            z-index: 2;
        }

        .menu-carousel-empty {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--gray-500);
        }

        .menu-carousel-empty i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 1rem;
            display: block;
        }
    </style>
@endpush

@section('content')
    <div class="container detail-container">
        {{-- Breadcrumbs Navigation & Header Actions --}}
        <div class="detail-header-nav">
            <div class="breadcrumbs-nav">
                <a href="{{ route('cafes.index') }}">Jelajahi</a>
                <i class="fas fa-chevron-right"></i>
                <span style="color: var(--coffee-dark);">{{ $cafe->name }}</span>
            </div>
            <div class="action-buttons">
                <button class="action-btn" onclick="shareCafe()" title="Bagikan">
                    <i class="fas fa-share-alt"></i> Bagikan
                </button>
                @auth
                    <button class="action-btn {{ Auth::user()->favoriteCafes->contains($cafe->id) ? 'active' : '' }}"
                        id="detailFavBtn" onclick="toggleDetailFavorite({{ $cafe->id }})">
                        <i class="{{ Auth::user()->favoriteCafes->contains($cafe->id) ? 'fas' : 'far' }} fa-bookmark"
                            id="detailFavIcon"></i>
                        <span
                            id="detailFavText">{{ Auth::user()->favoriteCafes->contains($cafe->id) ? 'Tersimpan' : 'Simpan' }}</span>
                    </button>
                @else
                    <button class="action-btn" onclick="promptLogin()">
                        <i class="far fa-bookmark"></i> Simpan
                    </button>
                @endauth
            </div>
        </div>

        {{-- Title block --}}
        <div class="header-title-section">
            <div class="detail-title-block">
                <h1>
                    {{ $cafe->name }}
                </h1>
                <div class="detail-meta-line">
                    <div>
                        <i class="fas fa-star"></i>
                        <strong>{{ number_format($cafe->average_rating, 1) }}</strong>
                        <span>({{ $cafe->reviews->where('status', 'approved')->count() }} ulasan)</span>
                    </div>
                    <span>•</span>
                    <span>{{ $cafe->address }}, {{ $cafe->city }}</span>
                    <span>•</span>
                    <span style="color: var(--primary); font-weight:700;">{{ $cafe->formatted_price_range }}</span>
                </div>
            </div>
        </div>

        {{-- Modern Photo Grid Gallery --}}
        @php
            $galleries = $cafe->galleries;
            $hasGalleries = $galleries->isNotEmpty();

            $fallback = 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800';
            $cafeImageUrl = $cafe->image_url ?? $fallback;
        @endphp
        <div class="gallery-grid">
            <!-- Main Large Photo (Left) -->
            <div class="gallery-item gallery-main"
                onclick="openLightbox('{{ $hasGalleries ? $galleries[0]->image_url : $cafeImageUrl }}')">
                <img src="{{ $hasGalleries ? $galleries[0]->image_url : $cafeImageUrl }}" alt="{{ $cafe->name }}"
                    style="cursor: pointer;">
            </div>
            <!-- Secondary Photo 1 (Top Middle) -->
            <div class="gallery-item gallery-secondary-1 laptop-photo"
                onclick="openLightbox('{{ $hasGalleries && $galleries->count() > 1 ? $galleries[1]->image_url : $cafeImageUrl }}')">
                <img src="{{ $hasGalleries && $galleries->count() > 1 ? $galleries[1]->image_url : $cafeImageUrl }}"
                    alt="Laptop and Cup" style="cursor: pointer;">
            </div>
            <!-- Secondary Photo 2 (Top Right) -->
            <div class="gallery-item gallery-secondary-2 machine-photo"
                onclick="openLightbox('{{ $hasGalleries && $galleries->count() > 2 ? $galleries[2]->image_url : $cafeImageUrl }}')">
                <img src="{{ $hasGalleries && $galleries->count() > 2 ? $galleries[2]->image_url : $cafeImageUrl }}"
                    alt="Espresso Machine" style="cursor: pointer;">
            </div>
            <!-- Tertiary Photo (Bottom Wide) -->
            <div class="gallery-item gallery-tertiary sofa-photo"
                onclick="openLightbox('{{ $hasGalleries && $galleries->count() > 3 ? $galleries[3]->image_url : $cafeImageUrl }}')">
                <img src="{{ $hasGalleries && $galleries->count() > 3 ? $galleries[3]->image_url : $cafeImageUrl }}"
                    alt="Comfortable seating" style="cursor: pointer;">
                <button class="gallery-btn-overlay" onclick="event.stopPropagation(); openGalleryModal();">
                    <i class="fas fa-images"></i> @if($hasGalleries) Lihat {{ $galleries->count() }} Foto @else Lihat Foto
                    @endif
                </button>
            </div>
        </div>

        {{-- Main layout section --}}
        <div class="detail-layout">
            <!-- Left: Main description & reviews -->
            <div>
                {{-- Stats Row --}}
                <div class="stats-row">
                    <div class="stat-card">
                        <div class="stat-card-value">{{ $cafe->reviews->where('status', 'approved')->count() }}</div>
                        <div class="stat-card-label">Review</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-value">{{ number_format($cafe->average_rating, 1) }}/5</div>
                        <div class="stat-card-label">Wifi Speed</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-value">{{ 10 + ($cafe->id % 15) }}+</div>
                        <div class="stat-card-label">Stopkontak</div>
                    </div>
                </div>

                {{-- Tentang Kafe --}}
                @if($cafe->description)
                    <div class="detail-section">
                        <h3 class="detail-section-title">Tentang Kafe Ini</h3>
                        <p style="color: var(--gray-600); line-height: 1.8; font-size: 1.05rem; font-weight: 500;">
                            {{ $cafe->description }}
                        </p>
                    </div>
                @endif

                {{-- Fasilitas Unggulan --}}
                <div class="detail-section">
                    <h3 class="detail-section-title">Fasilitas Unggulan</h3>
                    <div class="facilities-flex">
                        @forelse($cafe->facilities as $fac)
                            <div class="facility-card">
                                <i class="fas fa-{{ $fac->icon }}"></i>
                                <span class="facility-card-name">{{ $fac->name }}</span>
                            </div>
                        @empty
                            <p style="color: var(--gray-400);">Informasi fasilitas belum tersedia</p>
                        @endforelse
                    </div>
                </div>

                {{-- Peta Lokasi (tetap di kolom utama karena konten informatif utama) --}}
                <div class="detail-section">
                    <h3 class="detail-section-title">Lokasi</h3>
                    <div class="map-card">
                        @if($cafe->maps_embed_url)
                            <div class="map-iframe-wrapper">
                                <iframe src="{{ $cafe->maps_embed_url }}" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi {{ $cafe->name }}">
                                </iframe>
                            </div>
                        @else
                            <div
                                style="background: var(--gray-50); height: 180px; border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 1rem; border: 1px dashed var(--gray-200); margin-bottom: 1rem;">
                                <i class="fas fa-map-marked-alt"
                                    style="font-size: 2rem; color: var(--gray-300); margin-bottom: 0.75rem;"></i>
                                <p style="font-size: 0.8rem; color: var(--gray-500); font-weight: 500;">Peta belum
                                    tersedia untuk kafe ini.</p>
                            </div>
                        @endif
                        <p class="map-address">{{ $cafe->address }}, {{ $cafe->city }}</p>
                        <a href="{{ $cafe->maps_url ?? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($cafe->name . ' ' . $cafe->address) }}"
                            target="_blank" class="directions-link">
                            Buka di Google Maps <i class="fas fa-external-link-alt"
                                style="font-size: 0.75rem; margin-left: 0.25rem;"></i>
                        </a>
                    </div>
                </div>

                {{-- Rating & Review Section (dipindahkan ke kolom utama, di bawah Lokasi) --}}
                <div class="detail-section" id="ratingReviewSection">
                    <h3 class="detail-section-title">Rating & Review</h3>
                    <div class="review-header-block" style="margin-bottom: 1.5rem;">
                        <p style="color: var(--gray-500); font-size: 0.9rem; margin: 0;">Berikan pengalamanmu atau baca
                            ulasan
                            dari pengunjung lain.</p>
                    </div>

                    @auth
                        {{-- Add Review Form / User's Existing Review --}}
                        <div class="card" id="addReviewForm"
                            style="margin-bottom: 1.5rem; border-radius: 24px; border: 1px solid rgba(74, 52, 42, 0.08); box-shadow: 0 8px 24px rgba(74, 52, 42, 0.01);">
                            <div class="card-body" style="padding: 1.5rem;">
                                <h3
                                    style="font-size: 1.05rem; font-weight: 800; margin-bottom: 1.25rem; color: var(--coffee-dark);">
                                    Bagikan Pengalamanmu</h3>

                                @if(session('success'))
                                    <div
                                        style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 0.75rem 1rem; border-radius: 12px; margin-bottom: 1.25rem; font-size: 0.9rem;">
                                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                                    </div>
                                @endif

                                @if($userReview)
                                    <div
                                        style="border: 1px solid rgba(74, 52, 42, 0.08); border-radius: 16px; padding: 1.5rem; background: rgba(74, 52, 42, 0.02);">
                                        <div
                                            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                            <span style="font-size: 0.85rem; font-weight: 700; color: var(--primary);">Ulasan
                                                Anda</span>
                                            <span
                                                style="font-size: 0.8rem; color: var(--gray-400);">{{ $userReview->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div style="display: flex; gap: 0.25rem; color: var(--warning); margin-bottom: 1rem;">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $userReview->rating)
                                                    <i class="fas fa-star" style="font-size: 1.25rem;"></i>
                                                @else
                                                    <i class="far fa-star" style="font-size: 1.25rem;"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        @if($userReview->comment)
                                            <p
                                                style="color: var(--gray-600); line-height: 1.6; font-size: 0.9375rem; margin: 0 0 1rem 0;">
                                                {{ $userReview->comment }}
                                            </p>
                                        @endif
                                        @if($userReview->images->count() > 0)
                                            <div
                                                style="display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 0.5rem; margin-top: 0.5rem;">
                                                @foreach($userReview->images as $img)
                                                    <div
                                                        style="border-radius: 12px; overflow: hidden; border: 1px solid rgba(74, 52, 42, 0.08); aspect-ratio: 1/1;">
                                                        <img src="{{ $img->image_url }}" alt="Your review photo"
                                                            style="width: 100%; height: 100%; object-fit: cover;">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    <div style="margin-top: 1.25rem; text-align: right;">
                                        <button
                                            onclick="document.getElementById('editReviewForm').style.display = 'block'; this.style.display = 'none';"
                                            style="background: transparent; border: none; color: var(--primary); font-weight: 700; font-size: 0.9rem; cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem; padding: 0;">
                                            <i class="fas fa-pencil-alt"></i> Edit Ulasan
                                        </button>
                                    </div>
                                    {{-- Edit Form (hidden by default) --}}
                                    <div id="editReviewForm"
                                        style="display: none; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(74, 52, 42, 0.08);">
                                        <p
                                            style="font-size: 0.9rem; font-weight: 700; color: var(--coffee-dark); margin-bottom: 1rem;">
                                            Edit Ulasan Anda</p>
                                        <form action="{{ route('reviews.store', $cafe) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div style="margin-bottom: 1.25rem;">
                                                <label
                                                    style="display: block; margin-bottom: 0.65rem; font-weight: 700; color: var(--coffee-dark); font-size: 0.9rem;">Rating</label>
                                                <div class="star-rating" id="starRatingEdit">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="fas fa-star" data-value="{{ $i }}" onclick="setRatingEdit({{ $i }})"
                                                            onmouseover="hoverStarEdit({{ $i }})" onmouseout="resetStarsEdit()"></i>
                                                    @endfor
                                                </div>
                                                <input type="hidden" name="rating" id="ratingInputEdit"
                                                    value="{{ old('rating', $userReview->rating) }}">
                                            </div>
                                            <div class="form-group" style="margin-bottom: 1.25rem;">
                                                <label class="form-label"
                                                    style="font-weight: 700; color: var(--coffee-dark); font-size: 0.9rem;">Komentar</label>
                                                <textarea name="comment" class="form-control" rows="3"
                                                    placeholder="Ceritakan pengalamanmu di kafe ini..."
                                                    style="border-radius: 14px; border: 1.5px solid rgba(74, 52, 42, 0.1);">{{ old('comment', $userReview->comment) }}</textarea>
                                            </div>
                                            <div class="form-group" style="margin-bottom: 1.25rem;">
                                                <label class="form-label"
                                                    style="font-weight: 700; color: var(--coffee-dark); font-size: 0.9rem;">Unggah
                                                    Foto <span style="font-weight: 400; color: var(--gray-400);">(opsional, maks
                                                        5)</span></label>
                                                <div style="border: 1.5px dashed rgba(74, 52, 42, 0.2); border-radius: 12px; padding: 1.25rem; text-align: center; transition: all 0.2s;"
                                                    onmouseover="this.style.borderColor='var(--primary)'"
                                                    onmouseout="this.style.borderColor='rgba(74, 52, 42, 0.2)'">
                                                    <label for="reviewImageEdit"
                                                        style="cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: var(--gray-600);">
                                                        <i class="fas fa-camera"></i> Pilih Foto Baru
                                                    </label>
                                                    <input type="file" id="reviewImageEdit" name="images[]" accept="image/*"
                                                        multiple style="display: none;"
                                                        onchange="handleImageUpload(this, 'previewContainerEdit', 'imageCountEdit')">
                                                    <div id="previewContainerEdit"
                                                        style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1rem; justify-content: center;">
                                                    </div>
                                                    <span id="imageCountEdit"
                                                        style="display: block; margin-top: 0.5rem; font-size: 0.8rem; color: var(--gray-400);">Tidak
                                                        ada foto dipilih</span>
                                                </div>
                                                <p style="font-size: 0.8rem; color: var(--gray-500); margin-top: 0.5rem;">*
                                                    Upload foto baru akan mengganti foto lama.</p>
                                            </div>
                                            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                                                <button type="submit"
                                                    style="background: var(--coffee-dark); border-radius: 50px; font-weight:700; padding: 0.65rem 1.5rem; border: none; box-shadow: 0 4px 12px rgba(37,23,16,0.18); color: white; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;">
                                                    <i class="fas fa-paper-plane"></i> Simpan Perubahan
                                                </button>
                                                <button type="button"
                                                    onclick="document.getElementById('editReviewForm').style.display = 'none'; document.querySelector('#addReviewForm button[onclick*=\'editReviewForm\']').style.display = '';"
                                                    style="background: var(--white); border: 1.5px solid rgba(74, 52, 42, 0.1); border-radius: 50px; font-weight: 700; padding: 0.65rem 1.25rem; color: var(--coffee-dark); cursor: pointer;">
                                                    Batal
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @else
                                    @if($errors->any())
                                        <div
                                            style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 0.75rem 1rem; border-radius: 12px; margin-bottom: 1.25rem; font-size: 0.9rem;">
                                            <i class="fas fa-exclamation-circle"></i>
                                            @if($errors->has('error')) {{ $errors->first('error') }}
                                            @else {{ $errors->first() }}
                                            @endif
                                        </div>
                                    @endif
                                    <form action="{{ route('reviews.store', $cafe) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div style="margin-bottom: 1.25rem;">
                                            <label
                                                style="display: block; margin-bottom: 0.65rem; font-weight: 700; color: var(--coffee-dark); font-size: 0.9rem;">Rating</label>
                                            <div class="star-rating" id="starRating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star" data-value="{{ $i }}" onclick="setRating({{ $i }})"
                                                        onmouseover="hoverStar({{ $i }})" onmouseout="resetStars()"></i>
                                                @endfor
                                            </div>
                                            <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating', 0) }}">
                                            @error('rating')
                                                <span
                                                    style="color: var(--danger); font-size: 0.875rem; display: block; margin-top: 0.5rem;">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group" style="margin-bottom: 1.25rem;">
                                            <label class="form-label"
                                                style="font-weight: 700; color: var(--coffee-dark); font-size: 0.9rem;">Komentar</label>
                                            <textarea name="comment" class="form-control" rows="3"
                                                placeholder="Ceritakan pengalamanmu di kafe ini..."
                                                style="border-radius: 14px; border: 1.5px solid rgba(74, 52, 42, 0.1);">{{ old('comment') }}</textarea>
                                        </div>
                                        <div class="form-group" style="margin-bottom: 1.25rem;">
                                            <label class="form-label"
                                                style="font-weight: 700; color: var(--coffee-dark); font-size: 0.9rem;">Unggah
                                                Foto <span style="font-weight: 400; color: var(--gray-400);">(opsional, maks
                                                    5)</span></label>
                                            <div style="border: 1.5px dashed rgba(74, 52, 42, 0.2); border-radius: 12px; padding: 1.25rem; text-align: center; transition: all 0.2s;"
                                                onmouseover="this.style.borderColor='var(--primary)'"
                                                onmouseout="this.style.borderColor='rgba(74, 52, 42, 0.2)'">
                                                <label for="reviewImage"
                                                    style="cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: var(--gray-600);">
                                                    <i class="fas fa-camera"></i> Pilih Foto
                                                </label>
                                                <input type="file" id="reviewImage" name="images[]" accept="image/*" multiple
                                                    style="display: none;"
                                                    onchange="handleImageUpload(this, 'previewContainer', 'imageCount')">
                                                <div id="previewContainer"
                                                    style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1rem; justify-content: center;">
                                                </div>
                                                <span id="imageCount"
                                                    style="display: block; margin-top: 0.5rem; font-size: 0.8rem; color: var(--gray-400);">Tidak
                                                    ada foto dipilih</span>
                                            </div>
                                            @error('images.*')
                                                <span
                                                    style="color: var(--danger); font-size: 0.875rem; display: block; margin-top: 0.5rem;">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <button type="submit" class="btn btn-primary"
                                            style="background: var(--coffee-dark); border-radius: 50px; font-weight:700; padding: 0.65rem 1.5rem; border: none; box-shadow: 0 4px 12px rgba(37,23,16,0.18);">
                                            <i class="fas fa-paper-plane" style="font-size: 0.85rem; margin-right: 0.25rem;"></i>
                                            Kirim Review
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="card"
                            style="margin-bottom: 1.5rem; border-radius: 24px; border: 1px solid rgba(74, 52, 42, 0.08); text-align: center; padding: 2.25rem 1.5rem; background: var(--white);">
                            <div
                                style="width: 50px; height: 50px; background: rgba(74, 52, 42, 0.05); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                <i class="fas fa-comment-dots" style="font-size: 1.2rem;"></i>
                            </div>
                            <h4 style="font-size: 1.05rem; font-weight: 800; color: var(--coffee-dark); margin-bottom: 0.5rem;">
                                Masuk untuk Menulis Ulasan</h4>
                            <p
                                style="color: var(--gray-500); font-size: 0.85rem; margin-bottom: 1.5rem; max-width: 320px; margin-left: auto; margin-right: auto;">
                                Bagikan pengalaman bersantai Anda di kafe ini bersama komunitas pecinta kopi.</p>
                            <a href="{{ route('login') }}" class="btn btn-primary"
                                style="background: var(--coffee-dark); border-radius: 50px; font-weight:700; padding: 0.65rem 1.75rem;">
                                Masuk Ke Akun
                            </a>
                        </div>
                    @endauth

                    {{-- Review cards list --}}
                    <div>
                        @php
                            $displayedReviews = $cafe->reviews->where('status', 'approved');
                            if (auth()->check()) {
                                $displayedReviews = $displayedReviews->where('user_id', '!=', auth()->id());
                            }
                        @endphp
                        @forelse($displayedReviews as $review)
                            <div class="review-card review-item" {!! $loop->index > 2 ? 'style="display: none;"' : '' !!}>
                                <div class="review-card-header">
                                    <div class="review-card-user">
                                        <div class="review-card-avatar">{{ substr($review->user->name, 0, 1) }}</div>
                                        <div>
                                            <div class="review-card-name">{{ $review->user->name }}</div>
                                            <div class="review-card-date">{{ $review->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    <div class="review-card-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>
                                        @endfor
                                    </div>
                                </div>
                                @if($review->comment)
                                    <p class="review-card-comment">{{ $review->comment }}</p>
                                @endif

                                @if($review->images->count() > 0)
                                    <div class="review-attachments"
                                        style="margin-top: 1rem; display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 0.5rem;">
                                        @foreach($review->images as $img)
                                            <div class="review-attachment-img"
                                                style="aspect-ratio: 1/1; border-radius: 12px; overflow: hidden; border: 1px solid rgba(74, 52, 42, 0.08); cursor: pointer;"
                                                onclick="openLightbox('{{ $img->image_url }}')">
                                                <img src="{{ $img->image_url }}" alt="Review attachment"
                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div style="text-align: center; padding: 2.5rem 1rem; color: var(--gray-400);">
                                <i class="fas fa-comment-dots"
                                    style="font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.25; color: var(--primary);"></i>
                                <p style="font-weight: 700; font-size: 0.95rem; color: var(--coffee-dark);">Belum ada ulasan</p>
                                <p style="font-size: 0.8rem; margin-top: 0.25rem;">Jadilah orang pertama yang menulis ulasan di
                                    kafe ini!</p>
                            </div>
                        @endforelse
                    </div>

                    @if($displayedReviews->count() > 3)
                        <button id="showAllReviewsBtn" onclick="showAllReviews()" class="btn btn-secondary"
                            style="width: 100%; border-radius: 50px; font-weight:700; padding: 0.75rem; border: 1.5px solid rgba(74, 52, 42, 0.1); color: var(--coffee-dark); margin-top: 1rem; background: var(--white);">
                            Tampilkan Semua Review
                        </button>
                    @endif
                </div>
            </div>

            <!-- Right: Side columns (Rekomendasi Menu) -->
            <aside class="sidebar-wrapper">
                <div class="detail-section" style="margin-bottom: 0;">
                    <div class="review-header-block" style="margin-bottom: 1.25rem;">
                        <h3 class="detail-section-title" style="margin-bottom: 0;">Rekomendasi Menu</h3>
                    </div>

                    <div class="recommend-card" style="position: relative;">
                        <h3 class="rec-drink-name">Kopi {{ explode(' ', $cafe->name)[0] }} Signature</h3>
                        <p class="rec-drink-desc">Kopi susu gula aren racikan barista lokal dengan aroma kayu manis pilihan
                            yang nikmat.</p>

                        <div class="rec-price-section">
                            <span class="rec-price-label">Harga Rata-rata</span>
                            <span class="rec-price-value">Rp 35.000</span>
                        </div>

                        <button class="rec-menu-btn" onclick="openMenuModal()">Cek Menu</button>

                        <div class="rec-info-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Jam Operasional</strong><br>
                                <span style="opacity: 0.85;">{{ $cafe->opening_hours_display }}</span>
                            </div>
                        </div>

                        <div class="rec-info-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>Hubungi Kami</strong><br>
                                <span style="opacity: 0.85;">{{ $cafe->phone ?? '+62 812-3456-7890' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    {{-- Elegant Menu Modal --}}
    <div class="menu-modal-overlay" id="menuModal" onclick="if(event.target === this) closeMenuModal()">
        <div class="menu-modal-content">
            <div class="menu-modal-header">
                <h3 class="menu-modal-title">
                    <i class="fas fa-utensils" style="color: var(--primary);"></i> Menu {{ explode(' ', $cafe->name)[0] }}
                </h3>
                <button class="menu-modal-close" onclick="closeMenuModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="menu-modal-body" id="menuContainer">
                @forelse($cafe->menuItems as $item)
                    <div class="menu-carousel {{ $item->is_available ? '' : 'menu-item-unavailable' }}"
                        data-category="{{ $item->category }}">
                        <div class="track">
                            @forelse($item->images as $img)
                                <div class="slide">
                                    <img src="{{ $img->image_url }}" alt="{{ $item->name }}">
                                </div>
                            @empty
                                <div class="slide">
                                    <img src="https://images.unsplash.com/photo-1512838243191-e81e8f66f199?w=600&h=400&fit=crop"
                                        alt="{{ $item->name }}">
                                    <div class="menu-carousel-slide-overlay">
                                        <h4 class="menu-carousel-slide-name">
                                            {{ $item->name }}
                                            @if(!$item->is_available)
                                                <span class="menu-carousel-unavailable">Habis</span>
                                            @endif
                                        </h4>
                                        <div class="menu-carousel-slide-price">Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </div>
                                        @if($item->description)
                                            <p class="menu-carousel-slide-desc">{{ Str::limit($item->description, 100) }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforelse
                        </div>
                        <button class="menu-carousel-nav prev" onclick="slideCarousel(this, -1)" style="display:none;"><i
                                class="fas fa-chevron-left"></i></button>
                        <button class="menu-carousel-nav next" onclick="slideCarousel(this, 1)" style="display:none;"><i
                                class="fas fa-chevron-right"></i></button>
                    </div>
                @empty
                    <div class="menu-carousel-empty">
                        <i class="fas fa-utensils"></i>
                        <p style="color: var(--gray-500); font-weight: 600;">Belum ada data menu untuk kafe ini.</p>
                    </div>
                @endforelse

                <div id="emptyMenuState" style="display: none; text-align: center; padding: 3rem 1rem;">
                    <i class="fas fa-search"
                        style="font-size: 2.5rem; color: var(--gray-300); margin-bottom: 1rem; display: block;"></i>
                    <p style="color: var(--gray-500); font-weight: 600;">Menu untuk kategori ini belum tersedia.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Gallery Modal --}}
    <div class="menu-modal-overlay" id="galleryModal" onclick="if(event.target === this) closeGalleryModal()">
        <div class="menu-modal-content" style="max-width: 900px;">
            <div class="menu-modal-header">
                <h3 class="menu-modal-title">
                    <i class="fas fa-images" style="color: var(--primary);"></i> Galeri {{ explode(' ', $cafe->name)[0] }}
                </h3>
                <button class="menu-modal-close" onclick="closeGalleryModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="menu-modal-body" style="padding: 1.5rem;">
                @if($hasGalleries)
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                        @foreach($galleries as $gallery)
                            <div style="border-radius: 16px; overflow: hidden; border: 1px solid rgba(74, 52, 42, 0.08); cursor: pointer;"
                                onclick="openLightbox('{{ $gallery->image_url }}')">
                                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->caption ?: $cafe->name }}"
                                    style="width: 100%; height: 180px; object-fit: cover;">
                                @if($gallery->caption)
                                    <div style="padding: 0.5rem 0.75rem; font-size: 0.8rem; color: var(--gray-600); font-weight: 600;">
                                        {{ $gallery->caption }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                        <div style="border-radius: 16px; overflow: hidden; border: 1px solid rgba(74, 52, 42, 0.08); cursor: pointer;"
                            onclick="openLightbox('{{ $cafe->image_url }}')">
                            <img src="{{ $cafe->image_url }}" alt="{{ $cafe->name }}"
                                style="width: 100%; height: 180px; object-fit: cover;">
                        </div>
                        @if(!$cafe->image)
                            <div style="grid-column: 1 / -1; text-align: center; padding: 1.5rem;">
                                <i class="fas fa-info-circle"
                                    style="font-size: 1.5rem; color: var(--gray-300); margin-bottom: 0.5rem;"></i>
                                <p style="color: var(--gray-500); font-weight: 600; font-size: 0.875rem;">Galeri detail untuk kafe
                                    ini belum diunggah oleh admin.</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Lightbox --}}
    <div id="lightboxOverlay"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 99999; display: none; align-items: center; justify-content: center; cursor: pointer;"
        onclick="closeGalleryModal()">
        <img id="lightboxImg" src="" alt="Lightbox"
            style="max-width: 90vw; max-height: 90vh; border-radius: 8px; object-fit: contain;">
    </div>
@endsection


@push('scripts')
    <script>
        // Rating star interactions
        let currentRating = parseInt("{{ old('rating', 0) }}");

        // Initialize stars on page load
        document.addEventListener('DOMContentLoaded', function () {
            updateStars();
        });

        function setRating(rating) {
            currentRating = rating;
            document.getElementById('ratingInput').value = rating;
            updateStars();
        }

        function hoverStar(rating) {
            const stars = document.querySelectorAll('#starRating i');
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.classList.add('active');
                    star.className = 'fas fa-star active';
                } else {
                    star.classList.remove('active');
                    star.className = 'far fa-star';
                }
            });
        }

        function resetStars() { updateStars(); }

        function updateStars() {
            const stars = document.querySelectorAll('#starRating i');
            stars.forEach((star, index) => {
                if (index < currentRating) {
                    star.classList.add('active');
                    star.className = 'fas fa-star active';
                } else {
                    star.classList.remove('active');
                    star.className = 'far fa-star';
                }
            });
        }

        // Edit form star rating handlers
        let currentRatingEdit = parseInt("{{ old('rating', $userReview->rating ?? 0) }}");

        document.addEventListener('DOMContentLoaded', function () {
            updateStarsEdit();
        });

        function setRatingEdit(rating) {
            currentRatingEdit = rating;
            document.getElementById('ratingInputEdit').value = rating;
            updateStarsEdit();
        }

        function hoverStarEdit(rating) {
            const stars = document.querySelectorAll('#starRatingEdit i');
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.className = 'fas fa-star active';
                } else {
                    star.className = 'far fa-star';
                }
            });
        }

        function resetStarsEdit() { updateStarsEdit(); }

        function updateStarsEdit() {
            const stars = document.querySelectorAll('#starRatingEdit i');
            stars.forEach((star, index) => {
                if (index < currentRatingEdit) {
                    star.className = 'fas fa-star active';
                } else {
                    star.className = 'far fa-star';
                }
            });
        }

        // Multi image upload handler with preview (max 5)
        const MAX_IMAGES = 5;
        const imageUploads = {}; // key: containerId -> DataTransfer

        function handleImageUpload(input, previewContainerId, countLabelId) {
            const container = document.getElementById(previewContainerId);
            const countLabel = document.getElementById(countLabelId);
            const newFiles = Array.from(input.files);

            // Init DataTransfer for this container if not exist
            if (!imageUploads[previewContainerId]) {
                imageUploads[previewContainerId] = new DataTransfer();
            }
            const dt = imageUploads[previewContainerId];

            // Append new files
            newFiles.forEach(file => {
                if (file.size > 10 * 1024 * 1024) {
                    alert(`File "${file.name}" terlalu besar! Maksimal 10MB per foto.`);
                    return;
                }
                if (dt.items.length >= MAX_IMAGES) {
                    alert(`Maksimal ${MAX_IMAGES} foto yang dapat diunggah.`);
                    return;
                }
                dt.items.add(file);
            });

            // Rebuild input.files
            input.files = dt.files;

            // Render previews
            renderImagePreviews(container, countLabel, dt.files, previewContainerId);
        }

        function renderImagePreviews(container, countLabel, files, containerId) {
            container.innerHTML = '';
            Array.from(files).forEach((file, idx) => {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const wrap = document.createElement('div');
                    wrap.style.cssText = 'position: relative; width: 90px; height: 90px; border-radius: 10px; overflow: hidden; border: 1.5px solid rgba(74,52,42,0.1);';
                    wrap.innerHTML = `
                                                                <img src="${e.target.result}" alt="Preview ${idx + 1}" style="width: 100%; height: 100%; object-fit: cover;">
                                                                <button type="button" data-idx="${idx}" data-container="${containerId}" class="remove-preview-btn"
                                                                    style="position: absolute; top: 4px; right: 4px; width: 22px; height: 22px; border-radius: 50%; background: rgba(0,0,0,0.65); color: white; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; line-height: 1;">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            `;
                    container.appendChild(wrap);
                };
                reader.readAsDataURL(file);
            });

            if (files.length === 0) {
                countLabel.textContent = 'Tidak ada foto dipilih';
            } else {
                countLabel.textContent = `${files.length}/${MAX_IMAGES} foto dipilih`;
            }
        }

        // Delegate click for remove buttons
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.remove-preview-btn');
            if (!btn) return;

            const idx = parseInt(btn.getAttribute('data-idx'));
            const containerId = btn.getAttribute('data-container');
            const dt = imageUploads[containerId];
            if (!dt) return;

            // Rebuild DataTransfer without the removed index
            const newDt = new DataTransfer();
            Array.from(dt.files).forEach((file, i) => {
                if (i !== idx) newDt.items.add(file);
            });
            imageUploads[containerId] = newDt;

            // Find matching input by id
            const inputId = containerId === 'previewContainer' ? 'reviewImage' : 'reviewImageEdit';
            const input = document.getElementById(inputId);
            if (input) input.files = newDt.files;

            const container = document.getElementById(containerId);
            const countLabel = document.getElementById(containerId === 'previewContainer' ? 'imageCount' : 'imageCountEdit');
            renderImagePreviews(container, countLabel, newDt.files, containerId);
        });

        // Toggle Detail Favorite AJAX
        function toggleDetailFavorite(cafeId) {
            const btn = document.getElementById('detailFavBtn');
            const icon = document.getElementById('detailFavIcon');
            const text = document.getElementById('detailFavText');

            btn.disabled = true;
            fetch(`/cafes/${cafeId}/favorite`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data) {
                        if (data.active) {
                            btn.classList.add('active');
                            icon.className = 'fas fa-bookmark';
                            text.innerText = 'Tersimpan';
                        } else {
                            btn.classList.remove('active');
                            icon.className = 'far fa-bookmark';
                            text.innerText = 'Simpan';
                        }
                    }
                })
                .catch(err => console.error(err))
                .finally(() => {
                    btn.disabled = false;
                });
        }

        function shareCafe() {
            if (navigator.share) {
                navigator.share({
                    title: '{{ e($cafe->name) }}',
                    text: 'Temukan kafe impian di Purwokerto & Purbalingga!',
                    url: window.location.href
                }).then(() => console.log('Shared!'))
                    .catch(err => console.error(err));
            } else {
                // Fallback: Copy to clipboard
                navigator.clipboard.writeText(window.location.href);
                alert('Tautan kafe berhasil disalin ke papan klip Anda!');
            }
        }

        // Lightbox
        function openLightbox(src) {
            let overlay = document.getElementById('reviewLightbox');
            if (!overlay) {
                overlay = document.createElement('div');
                overlay.id = 'reviewLightbox';
                overlay.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.85);z-index:9999;display:flex;align-items:center;justify-content:center;cursor:pointer;animation:fadeIn 0.2s ease;';
                overlay.innerHTML = '<img src="" alt="Full view" style="max-width:90vw;max-height:90vh;border-radius:12px;box-shadow:0 8px 32px rgba(0,0,0,0.4);">';
                overlay.addEventListener('click', closeLightbox);
                document.body.appendChild(overlay);
            }
            overlay.querySelector('img').src = src;
            overlay.style.display = 'flex';
        }

        function closeLightbox() {
            const overlay = document.getElementById('reviewLightbox');
            if (overlay) overlay.remove();
        }

        function promptLogin() {
            if (confirm('Anda perlu masuk (login) terlebih dahulu untuk membookmark kafe ke wishlist. Ingin login sekarang?')) {
                window.location.href = "{{ route('login') }}";
            }
        }

        // Show all hidden reviews with smooth animation
        function showAllReviews() {
            const hiddenItems = document.querySelectorAll('.review-item[style*="display: none"]');
            hiddenItems.forEach((item, i) => {
                setTimeout(() => {
                    item.style.display = 'block';
                    item.style.opacity = '0';
                    item.style.transform = 'translateY(16px)';
                    item.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
                    requestAnimationFrame(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'translateY(0)';
                    });
                }, i * 80);
            });
            // Replace button with "all shown" text
            const btn = document.getElementById('showAllReviewsBtn');
            if (btn) {
                setTimeout(() => {
                    btn.style.transition = 'opacity 0.3s';
                    btn.style.opacity = '0';
                    setTimeout(() => {
                        btn.outerHTML = '<div style="text-align:center; margin-top:1rem; font-size:0.85rem; color:var(--gray-400); font-weight:500;">Semua review telah ditampilkan</div>';
                    }, 300);
                }, hiddenItems.length * 80 + 200);
            }
        }

        // Modal Menu Functions
        function openMenuModal() {
            document.body.style.overflow = 'hidden'; // Prevent scrolling background
            const modal = document.getElementById('menuModal');
            modal.classList.add('active');

            // Setup carousels: show/hide nav buttons based on slide count
            modal.querySelectorAll('.menu-carousel').forEach(carousel => {
                const track = carousel.querySelector('.track');
                const slides = track.querySelectorAll('.slide');
                const total = slides.length;

                if (total > 1) {
                    const prevBtn = carousel.querySelector('.menu-carousel-nav.prev');
                    const nextBtn = carousel.querySelector('.menu-carousel-nav.next');
                    prevBtn.style.display = 'flex';
                    nextBtn.style.display = 'flex';
                }
            });
        }

        function closeMenuModal() {
            document.body.style.overflow = '';
            document.getElementById('menuModal').classList.remove('active');
        }

        // Gallery Modal Functions
        function openGalleryModal() {
            document.body.style.overflow = 'hidden';
            const modal = document.getElementById('galleryModal');
            if (modal) {
                modal.classList.add('active');
            }
        }

        function closeGalleryModal() {
            document.body.style.overflow = '';
            const modal = document.getElementById('galleryModal');
            if (modal) modal.classList.remove('active');
            const lightbox = document.getElementById('lightboxOverlay');
            if (lightbox) {
                lightbox.classList.remove('active');
                lightbox.style.display = 'none';
            }
        }

        function openLightbox(src) {
            const lightbox = document.getElementById('lightboxOverlay');
            const img = document.getElementById('lightboxImg');
            if (lightbox && img) {
                img.src = src;
                lightbox.classList.add('active');
                lightbox.style.display = 'flex';
            }
        }

        function filterMenu(category, btnElement) {
            // Update active tab
            document.querySelectorAll('.menu-tab-btn').forEach(btn => btn.classList.remove('active'));
            btnElement.classList.add('active');

            // Filter items
            const items = document.querySelectorAll('.menu-carousel');
            let visibleCount = 0;

            items.forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            // Show empty state if no items
            document.getElementById('emptyMenuState').style.display = visibleCount === 0 ? 'block' : 'none';
        }

        function slideCarousel(btn, direction) {
            const carousel = btn.closest('.menu-carousel');
            const track = carousel.querySelector('.track');
            const slides = carousel.querySelectorAll('.slide');
            const total = slides.length;

            if (total <= 1) {
                return;
            }

            // Get current index from dataset
            let current = parseInt(carousel.dataset.currentSlide || '0', 10);
            current = (current + direction + total) % total;
            carousel.dataset.currentSlide = current;

            track.style.transform = `translateX(-${current * 100}%)`;
        }
    </script>
@endpush