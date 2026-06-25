@extends('layouts.app')

@section('title', 'Profil Saya - CafeFinder')

@push('styles')
<style>
    /* Custom Luxury Variables */
    :root {
        --espresso-dark: #1F120C;
        --gold-bronze: #C5A880;
        --latte-cream: #F9F6F0;
        --glass-bg: rgba(255, 255, 255, 0.88);
        --glass-border: rgba(74, 52, 42, 0.08);
        --gold-glow: 0 0 15px rgba(197, 168, 128, 0.3);
    }

    /* Hero Banner Premium */
    .profile-hero-banner {
        height: 180px;
        background: linear-gradient(135deg, var(--espresso-dark) 0%, var(--primary) 50%, var(--primary-light) 100%);
        border-radius: 24px;
        position: relative;
        overflow: hidden;
        margin-top: 1.5rem;
        box-shadow: inset 0 0 40px rgba(0,0,0,0.3), 0 10px 25px rgba(74, 52, 42, 0.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 3rem;
    }

    .profile-hero-banner::after {
        content: '';
        position: absolute;
        inset: -50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.06) 0%, transparent 60%);
        animation: rotateGlow 25s linear infinite;
        pointer-events: none;
    }

    @keyframes rotateGlow {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Grid Layout Utama */
    .profile-layout-container {
        margin-top: 2rem;
        position: relative;
        z-index: 5;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: 310px 1fr;
        gap: 2rem;
        align-items: start;
    }



    /* Sidebar Kiri - Glassmorphic Card */
    .profile-sidebar {
        position: sticky;
        top: 100px;
        z-index: 10;
    }

    .profile-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 28px;
        box-shadow: 0 15px 35px rgba(74, 52, 42, 0.04);
        padding: 2.25rem 1.5rem 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .profile-card:hover {
        box-shadow: 0 20px 45px rgba(74, 52, 42, 0.06);
        border-color: rgba(74, 52, 42, 0.12);
    }

    .profile-avatar-container {
        margin-bottom: 1.25rem;
    }

    .profile-avatar-wrapper {
        position: relative;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        overflow: hidden;
        cursor: pointer;
        box-shadow: 0 10px 25px rgba(37, 23, 16, 0.35);
        border: 4px solid var(--white);
        background: var(--white);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .profile-avatar-wrapper::after {
        content: '';
        position: absolute;
        inset: -2px;
        border-radius: 50%;
        padding: 2px;
        background: linear-gradient(135deg, var(--gold-bronze) 0%, var(--primary-light) 100%);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
    }

    .profile-avatar-wrapper:hover {
        transform: scale(1.04) rotate(3deg);
        box-shadow: 0 12px 30px rgba(37, 23, 16, 0.4);
    }

    .profile-avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-avatar-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--espresso-dark) 0%, var(--primary) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-weight: 800;
        font-size: 2.75rem;
    }

    .avatar-upload-overlay {
        position: absolute;
        inset: 0;
        background: rgba(31, 18, 12, 0.8);
        color: var(--white);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 0.65rem;
        font-weight: 700;
        opacity: 0;
        transition: all 0.3s ease;
        z-index: 2;
    }

    .profile-avatar-wrapper:hover .avatar-upload-overlay {
        opacity: 1;
    }

    /* Meta Info */
    .profile-meta-info {
        text-align: center;
        margin-bottom: 1.75rem;
        width: 100%;
    }

    .profile-role {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.85rem;
        border-radius: 50px;
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 0.75rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    }

    .profile-role.admin {
        background: rgba(239, 68, 68, 0.08);
        color: var(--danger);
        border: 1px solid rgba(239, 68, 68, 0.15);
    }

    .profile-role.member {
        background: rgba(74, 52, 42, 0.06);
        color: var(--primary);
        border: 1px solid rgba(74, 52, 42, 0.12);
    }

    .profile-name-text {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--coffee-dark);
        letter-spacing: -0.02em;
        line-height: 1.25;
    }

    .profile-email-text {
        font-size: 0.8125rem;
        color: var(--gray-400);
        font-weight: 600;
        margin-top: 0.2rem;
    }

    /* Navigasi Tab Vertikal Premium */
    .profile-nav-menu {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        border-top: 1px solid rgba(74, 52, 42, 0.06);
        border-bottom: 1px solid rgba(74, 52, 42, 0.06);
        padding: 1.25rem 0;
        margin-bottom: 1.25rem;
    }

    .profile-nav-item {
        width: 100%;
        background: transparent;
        border: none;
        padding: 0.85rem 1.15rem;
        border-radius: 16px;
        display: flex;
        align-items: center;
        gap: 0.85rem;
        font-family: inherit;
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--gray-500);
        cursor: pointer;
        text-align: left;
        position: relative;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .profile-nav-item i {
        font-size: 1rem;
        width: 20px;
        text-align: center;
        color: var(--gray-400);
        transition: all 0.3s ease;
    }

    .profile-nav-item:hover {
        color: var(--primary);
        background: rgba(74, 52, 42, 0.04);
    }

    .profile-nav-item:hover i {
        color: var(--primary);
        transform: translateX(3px);
    }

    .profile-nav-item.active {
        color: var(--white);
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        box-shadow: 0 8px 18px rgba(74, 52, 42, 0.18);
    }

    .profile-nav-item.active i {
        color: var(--white);
    }

    .profile-nav-item.active::before {
        content: '';
        position: absolute;
        left: 4px;
        top: 25%;
        height: 50%;
        width: 4px;
        background: var(--gold-bronze);
        border-radius: 10px;
    }

    .nav-badge {
        margin-left: auto;
        background: var(--latte-cream);
        color: var(--primary);
        font-size: 0.75rem;
        font-weight: 800;
        padding: 0.15rem 0.55rem;
        border-radius: 50px;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
    }

    .profile-nav-item.active .nav-badge {
        background: rgba(255, 255, 255, 0.2);
        color: var(--white);
    }

    /* Grid Statistik */
    .profile-stats-grid {
        width: 100%;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
    }

    .profile-stat-item {
        text-align: center;
        background: rgba(74, 52, 42, 0.02);
        border: 1px solid rgba(74, 52, 42, 0.04);
        border-radius: 16px;
        padding: 0.85rem 0.5rem;
        transition: all 0.3s ease;
    }

    .profile-stat-item:hover {
        background: rgba(74, 52, 42, 0.05);
        transform: translateY(-2px);
    }

    .stat-val {
        display: block;
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--primary);
        line-height: 1.2;
    }

    .stat-lbl {
        font-size: 0.65rem;
        color: var(--gray-400);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-top: 0.2rem;
    }

    /* Konten Kanan - Glassmorphic Card */
    .profile-content-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 28px;
        border: 1px solid var(--glass-border);
        box-shadow: 0 15px 35px rgba(74, 52, 42, 0.03);
        padding: 2.75rem 2.5rem;
        min-height: 520px;
    }

    .content-header {
        border-bottom: 2px solid var(--gray-50);
        padding-bottom: 1.25rem;
        margin-bottom: 2.25rem;
        position: relative;
    }

    .content-header::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 50px;
        height: 2px;
        background: var(--gold-bronze);
    }

    .content-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--coffee-dark);
        letter-spacing: -0.02em;
    }

    .content-subtitle {
        font-size: 0.85rem;
        color: var(--gray-400);
        margin-top: 0.3rem;
        font-weight: 600;
    }

    .profile-tab-panel {
        display: none;
        animation: panelFade 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .profile-tab-panel.active {
        display: block;
    }

    @keyframes panelFade {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Review Cards Modern & Premium */
    .review-history-item {
        background: var(--white);
        border: 1px solid rgba(74, 52, 42, 0.05);
        border-radius: 20px;
        padding: 1.75rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.01);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        position: relative;
        overflow: hidden;
    }

    .review-history-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(74, 52, 42, 0.06);
        border-color: var(--latte-medium);
    }

    .featured-review-badge {
        position: absolute;
        top: 0;
        right: 0;
        background: linear-gradient(135deg, var(--gold-bronze) 0%, var(--primary) 100%);
        color: var(--white);
        font-size: 0.62rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 0.3rem 0.85rem;
        border-bottom-left-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .rating-stars {
        color: var(--warning);
        font-size: 0.85rem;
        display: flex;
        gap: 0.15rem;
    }

    .review-date {
        font-size: 0.78rem;
        color: var(--gray-400);
        font-weight: 600;
    }

    .review-comment-box {
        color: var(--gray-700);
        font-size: 0.95rem;
        line-height: 1.6;
        background: linear-gradient(135deg, rgba(253, 251, 247, 0.6) 0%, rgba(245, 241, 234, 0.6) 100%);
        border: 1px solid rgba(74, 52, 42, 0.04);
        padding: 1.1rem 1.4rem;
        border-radius: 14px;
        border-left: 4px solid var(--primary-light);
        margin: 0.25rem 0 0;
        font-style: italic;
    }

    /* Input & Form Premium */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--gray-500);
        margin-bottom: 0.5rem;
    }

    .input-icon-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon-wrapper i {
        position: absolute;
        left: 1.25rem;
        color: var(--gray-400);
        font-size: 0.95rem;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .form-control-premium {
        width: 100%;
        padding: 0.95rem 1rem 0.95rem 2.75rem; /* Sisakan ruang untuk ikon */
        border: 1.5px solid var(--gray-200);
        border-radius: 16px;
        font-family: inherit;
        font-size: 0.92rem;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: rgba(255, 255, 255, 0.6);
        color: var(--coffee-dark);
    }

    .form-control-premium:focus {
        outline: none;
        border-color: var(--primary);
        background: var(--white);
        box-shadow: 0 0 0 4px rgba(74, 52, 42, 0.08);
    }

    .form-control-premium:focus + i {
        color: var(--primary);
    }

    .textarea-premium {
        padding-left: 1.25rem; /* Tanpa ikon kiri untuk textarea */
        min-height: 120px;
        resize: vertical;
    }

    .btn-premium-action {
        background: linear-gradient(135deg, var(--espresso-dark) 0%, var(--primary) 100%);
        color: var(--white) !important;
        border-radius: 16px;
        padding: 0.95rem 2.25rem;
        font-weight: 700;
        font-size: 0.92rem;
        box-shadow: 0 8px 20px rgba(37, 23, 16, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.1);
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-premium-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(37, 23, 16, 0.35);
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    }

    .btn-premium-action:active {
        transform: translateY(0);
    }

    /* Helper & Utilitas */
    .d-flex-between {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .d-flex-align {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Avatar Choice Modal */
    .avatar-menu-modal {
        position: fixed;
        inset: 0;
        background: rgba(37, 23, 16, 0.5);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1100;
        opacity: 0;
        transition: opacity 0.25s ease;
    }

    .avatar-menu-modal.show {
        display: flex;
        opacity: 1;
    }

    .avatar-menu-content {
        background: var(--bg-cream);
        border-radius: 24px;
        width: 100%;
        max-width: 320px;
        padding: 1.5rem;
        box-shadow: 0 20px 50px rgba(37, 23, 16, 0.3);
        border: 1px solid rgba(74, 52, 42, 0.08);
        transform: translateY(20px);
        transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        text-align: center;
    }

    .avatar-menu-modal.show .avatar-menu-content {
        transform: translateY(0);
    }

    .avatar-menu-title {
        font-weight: 800;
        color: var(--coffee-dark);
        font-size: 1.1rem;
        margin: 0 0 0.5rem 0;
    }

    .avatar-menu-btn {
        width: 100%;
        padding: 0.85rem;
        border-radius: 14px;
        font-weight: 700;
        font-size: 0.9rem;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
    }

    .avatar-menu-btn.primary {
        background: var(--primary);
        color: var(--white);
    }

    .avatar-menu-btn.primary:hover {
        background: var(--primary-light);
    }

    .avatar-menu-btn.danger {
        background: #FEE2E2;
        color: #DC2626;
        border: 1px solid #FCA5A5;
    }

    .avatar-menu-btn.danger:hover {
        background: #FCA5A5;
        color: #991B1B;
    }

    .avatar-menu-btn.cancel {
        background: var(--white);
        color: var(--gray-500);
        border: 1px solid rgba(74, 52, 42, 0.1);
    }

    .avatar-menu-btn.cancel:hover {
        background: var(--gray-50);
        color: var(--coffee-dark);
    }

    @media (max-width: 992px) {
        .profile-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .profile-layout-container {
            margin-top: 1.5rem;
        }
        .profile-sidebar {
            position: static;
        }
        .profile-content-card {
            padding: 1.75rem 1.25rem;
            min-height: auto;
        }
        .profile-hero-banner {
            padding: 0 1.5rem;
            height: 140px;
        }
        .profile-hero-banner h1 {
            font-size: 1.5rem !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container" style="max-width: 1100px; margin-bottom: 5rem;">
    
    {{-- Hero Banner Premium --}}
    <div class="profile-hero-banner">
        <div style="z-index: 2;">
            <span style="color: var(--gold-bronze); font-weight: 800; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.18em; display: block; margin-bottom: 2px;">Portal Anggota</span>
            <h1 style="color: var(--white); font-weight: 900; font-size: 2rem; letter-spacing: -0.02em; text-shadow: 0 2px 10px rgba(0,0,0,0.15);">Kelola Profil Anda</h1>
        </div>
        <div style="z-index: 2; color: rgba(255,255,255,0.06); font-size: 6rem; pointer-events: none; transform: rotate(-15deg) translateY(-5px); margin-right: 1.5rem;">
            <i class="fas fa-mug-hot"></i>
        </div>
    </div>

    {{-- Layout Grid Belah 2 Kiri & Kanan --}}
    <div class="profile-layout-container">
        
        {{-- Alert Notifikasi Sukses --}}
        @if (session('success'))
            <div class="alert alert-success" style="margin-bottom: 2rem; border-radius: 16px; border: 1px solid rgba(16, 185, 129, 0.2); background: linear-gradient(135deg, rgba(16, 185, 129, 0.08) 0%, rgba(16, 185, 129, 0.03) 100%); box-shadow: 0 4px 15px rgba(16, 185, 129, 0.04); z-index: 10; position: relative;">
                <i class="fas fa-check-circle" style="font-size: 1.2rem; color: #10B981;"></i>
                <span style="font-weight: 700; color: #065F46;">{{ session('success') }}</span>
            </div>
        @endif

        <div class="profile-grid">
            
            {{-- BAGIAN KIRI: Sidebar Profil & Navigasi --}}
            <div class="profile-sidebar">
                <div class="profile-card">
                    
                    {{-- Area Avatar --}}
                    <div class="profile-avatar-container">
                        <div class="profile-avatar-wrapper" onclick="openAvatarMenu()" title="Klik untuk mengelola foto profil">
                            @if($user->avatar)
                                <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}" class="profile-avatar-img">
                            @else
                                <div class="profile-avatar-placeholder">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                            <div class="avatar-upload-overlay">
                                <i class="fas fa-camera" style="font-size: 1.15rem; margin-bottom: 4px;"></i>
                                <span>Kelola Foto</span>
                            </div>
                        </div>
                        @error('avatar')
                            <div class="invalid-feedback-custom" style="display: block; text-align: center; margin-top: 0.75rem;">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Modal Pilihan Avatar --}}
                    <div class="avatar-menu-modal" id="avatarMenuModal" onclick="if(event.target === this) closeAvatarMenu()">
                        <div class="avatar-menu-content">
                            <h4 class="avatar-menu-title">Foto Profil</h4>
                            <button type="button" class="avatar-menu-btn primary" onclick="triggerAvatarUpload()">
                                <i class="fas fa-upload"></i> Unggah Foto Baru
                            </button>
                            @if($user->avatar)
                                <button type="button" class="avatar-menu-btn danger" onclick="triggerAvatarDelete()">
                                    <i class="fas fa-trash-alt"></i> Hapus Foto Saat Ini
                                </button>
                            @endif
                            <button type="button" class="avatar-menu-btn cancel" onclick="closeAvatarMenu()">
                                Batal
                            </button>
                        </div>
                    </div>

                    {{-- Metadata Pengguna --}}
                    <div class="profile-meta-info">
                        <span class="profile-role {{ $user->role }}">
                            <i class="fas {{ $user->isAdmin() ? 'fa-shield-alt' : 'fa-user' }}" style="font-size: 0.65rem; margin-right: 0.25rem;"></i>
                            {{ $user->role }}
                        </span>
                        <h2 class="profile-name-text">{{ $user->name }}</h2>
                        <p class="profile-email-text"><i class="far fa-envelope" style="margin-right: 0.25rem;"></i> {{ $user->email }}</p>
                        @if($user->phone)
                            <p class="profile-email-text" style="margin-top: 0.25rem;"><i class="fas fa-phone" style="margin-right: 0.25rem;"></i> {{ $user->phone }}</p>
                        @else
                            <p class="profile-email-text" style="margin-top: 0.25rem; opacity: 0.6;"><i class="fas fa-phone" style="margin-right: 0.25rem;"></i> Belum ada nomor HP</p>
                        @endif
                        
                        @if($user->bio)
                            <p style="font-size: 0.85rem; color: var(--gray-500); margin-top: 0.85rem; line-height: 1.45; padding: 0 0.5rem; word-break: break-word; font-style: italic; border-left: 2px solid var(--latte-medium);">
                                "{{ $user->bio }}"
                            </p>
                        @endif

                        @if($user->preferences)
                            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(74, 52, 42, 0.06); text-align: left;">
                                <span style="font-size: 0.75rem; font-weight: 700; color: var(--coffee-dark); text-transform: uppercase; display: block; margin-bottom: 0.35rem; letter-spacing: 0.05em;">Preferensi Kopi</span>
                                <div style="display: inline-block; background: var(--latte-cream); color: var(--coffee-dark); font-size: 0.8rem; padding: 0.35rem 0.75rem; border-radius: 20px; font-weight: 600; border: 1px solid rgba(74, 52, 42, 0.05);">
                                    <i class="fas fa-heart" style="color: var(--primary); margin-right: 0.25rem; font-size: 0.75rem;"></i> {{ $user->preferences }}
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Navigasi Tab Vertikal --}}
                    <div class="profile-nav-menu">
                        <button class="profile-nav-item" id="reviews-tab" onclick="switchTab('reviews-tab')">
                            <i class="far fa-comment-alt"></i>
                            <span>Riwayat Review</span>
                            <span class="nav-badge">{{ $totalReviews }}</span>
                        </button>
                        
                        <button class="profile-nav-item" id="settings-tab" onclick="switchTab('settings-tab')">
                            <i class="far fa-edit"></i>
                            <span>Edit Profil</span>
                        </button>
                        
                        <button class="profile-nav-item" id="security-tab" onclick="switchTab('security-tab')">
                            <i class="fas fa-shield-alt"></i>
                            <span>Keamanan</span>
                        </button>
                    </div>

                    {{-- Statistik Angka Ringkas --}}
                    <div class="profile-stats-grid">
                        <div class="profile-stat-item">
                            <span class="stat-val">{{ $totalReviews }}</span>
                            <span class="stat-lbl">Ulasan</span>
                        </div>
                        <div class="profile-stat-item">
                            <span class="stat-val">
                                {{ $averageRating }} <i class="fas fa-star" style="font-size: 0.8rem; color: var(--warning); vertical-align: -1px;"></i>
                            </span>
                            <span class="stat-lbl">Rata-rata</span>
                        </div>
                    </div>

                </div>
            </div>

            {{-- BAGIAN KANAN: Konten Panel Tab Aktif --}}
            <div class="profile-content">
                <div class="profile-content-card">
                    
                    {{-- Panel 1: Riwayat Review --}}
                    <div class="profile-tab-panel" id="reviews-panel">
                        <div class="content-header">
                            <h2 class="content-title">Riwayat Review</h2>
                            <p class="content-subtitle">Daftar ulasan kafe yang telah Anda tulis untuk komunitas.</p>
                        </div>
                        
                        @forelse($reviews as $review)
                            <div class="review-history-item">
                                @if($review->rating === 5)
                                    <div class="featured-review-badge">
                                        <i class="fas fa-award"></i> Ulasan Unggulan
                                    </div>
                                @endif
                                
                                <div class="d-flex-between">
                                    <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--coffee-dark);">
                                        <a href="{{ route('cafes.show', $review->cafe->id) }}" style="color: var(--coffee-dark); transition: color 0.2s;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--coffee-dark)'">
                                            <i class="fas fa-mug-hot" style="color: var(--primary-light); margin-right: 0.4rem; font-size: 1rem;"></i>
                                            {{ $review->cafe->name }}
                                        </a>
                                    </h3>
                                    <span class="review-date">
                                        <i class="far fa-clock" style="margin-right: 0.25rem;"></i>
                                        {{ $review->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                
                                <div class="d-flex-align">
                                    <div class="rating-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>
                                        @endfor
                                    </div>
                                    <span style="font-weight: 800; font-size: 0.8rem; color: var(--gray-600); margin-left: 0.3rem;">
                                        {{ $review->rating }} / 5
                                    </span>
                                </div>
                                
                                <p class="review-comment-box">
                                    "{{ $review->comment }}"
                                </p>
                            </div>
                        @empty
                            <div class="text-center" style="padding: 4.5rem 1.5rem; border: 2px dashed var(--gray-200); border-radius: 20px; background: rgba(255,255,255,0.4);">
                                <div style="width: 65px; height: 65px; background: var(--latte-cream); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; color: var(--primary-light);">
                                    <i class="far fa-comments" style="font-size: 1.75rem;"></i>
                                </div>
                                <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 0.5rem; color: var(--coffee-dark);">Belum Ada Ulasan</h3>
                                <p style="color: var(--gray-500); max-width: 320px; margin: 0 auto 1.75rem; font-size: 0.875rem; line-height: 1.5; font-weight: 500;">
                                    Anda belum pernah menulis ulasan untuk kafe manapun. Ayo kunjungi kafe dan berikan ulasan Anda!
                                </p>
                                <a href="{{ route('cafes.index') }}" class="btn btn-primary btn-sm" style="box-shadow: 0 4px 12px rgba(74, 52, 42, 0.15);">
                                    <i class="fas fa-search"></i> Cari Kafe
                                </a>
                            </div>
                        @endforelse
                    </div>

                    {{-- Panel 2: Edit Profil --}}
                    <div class="profile-tab-panel" id="settings-panel">
                        <div class="content-header">
                            <h2 class="content-title">Edit Profil</h2>
                            <p class="content-subtitle">Ubah informasi akun dan biodata singkat Anda di bawah ini.</p>
                        </div>

                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profileForm">
                            @csrf
                            @method('PUT')

                            {{-- Input Avatar File (Tersembunyi, dipicu lewat klik avatar) --}}
                            <input type="file" name="avatar" id="avatarInput" style="display: none;" accept="image/jpeg,image/png,image/jpg,image/gif" onchange="previewAvatar(this)">
                            <input type="hidden" name="delete_avatar" id="deleteAvatarInput" value="0">

                            <div class="form-group">
                                <label class="form-label" for="name">Nama Lengkap</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-user-edit"></i>
                                    <input type="text" name="name" id="name" class="form-control-premium @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                </div>
                                @error('name')
                                    <div class="invalid-feedback-custom">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="email" style="opacity: 0.85;">Alamat Email <span style="font-size: 0.75rem; font-weight: 400; color: var(--gray-400); text-transform: none;">(Tidak dapat diubah)</span></label>
                                <div class="input-icon-wrapper" style="background-color: #f3f4f6; cursor: not-allowed; border-radius: 14px; border: 1.5px solid #e5e7eb; box-shadow: none;">
                                    <i class="fas fa-envelope" style="color: #9ca3af;"></i>
                                    <input type="email" id="email" class="form-control-premium" value="{{ $user->email }}" disabled style="cursor: not-allowed; background-color: #f3f4f6 !important; color: #9ca3af !important; border: none !important; box-shadow: none !important; -webkit-user-select: none; user-select: none;">
                                </div>
                            </div>
 
                            <div class="form-group">
                                <label class="form-label" for="phone">Nomor HP</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-phone"></i>
                                    <input type="text" name="phone" id="phone" class="form-control-premium @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 08123456789">
                                </div>
                                @error('phone')
                                    <div class="invalid-feedback-custom">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="bio">Bio Singkat</label>
                                <textarea name="bio" id="bio" class="form-control-premium textarea-premium @error('bio') is-invalid @enderror" placeholder="Ceritakan sedikit tentang Anda (contoh: kegemaran kopi Anda, tempat nongkrong favorit)..." style="resize: vertical;">{{ old('bio', $user->bio) }}</textarea>
                                @error('bio')
                                    <div class="invalid-feedback-custom">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="preferences">Preferensi Kopi</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-heart"></i>
                                    <input type="text" name="preferences" id="preferences" class="form-control-premium @error('preferences') is-invalid @enderror" value="{{ old('preferences', $user->preferences) }}" placeholder="Contoh: Kopi Hitam, Es Kopi Susu, Matcha">
                                </div>
                                @error('preferences')
                                    <div class="invalid-feedback-custom">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div style="margin-top: 2rem;">
                                <button type="submit" class="btn-premium-action">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Panel 3: Keamanan --}}
                    <div class="profile-tab-panel" id="security-panel">
                        <div class="content-header">
                            <h2 class="content-title">Keamanan Akun</h2>
                            <p class="content-subtitle">Ubah password Anda untuk menjaga tingkat keamanan akun Anda.</p>
                        </div>

                        <form method="POST" action="{{ route('profile.password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label class="form-label" for="current_password">Password Saat Ini</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-unlock-alt"></i>
                                    <input type="password" name="current_password" id="current_password" class="form-control-premium @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                                </div>
                                @error('current_password')
                                    <div class="invalid-feedback-custom">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="password">Password Baru</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" name="password" id="password" class="form-control-premium @error('password') is-invalid @enderror" required autocomplete="new-password">
                                </div>
                                <p style="color: var(--gray-400); font-size: 0.76rem; margin-top: 0.45rem; line-height: 1.45; font-weight: 600;">
                                    <i class="fas fa-info-circle" style="color: var(--gold-bronze); margin-right: 0.25rem;"></i>
                                    Password minimal 8 karakter dengan kombinasi 1 huruf kapital, 1 huruf kecil, 1 angka, dan 1 simbol (@$!%*#?&^).
                                </p>
                                @error('password')
                                    <div class="invalid-feedback-custom">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-check-double"></i>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control-premium" required autocomplete="new-password">
                                </div>
                            </div>

                            <div style="margin-top: 2rem;">
                                <button type="submit" class="btn-premium-action">
                                    <i class="fas fa-key"></i> Perbarui Password
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tentukan tab aktif pertama kali berdasarkan error validasi
        let activeTabId = 'reviews-tab';
        
        @if ($errors->has('current_password') || $errors->has('password'))
            activeTabId = 'security-tab';
        @elseif (session('success') && str_contains(session('success'), 'Password'))
            activeTabId = 'security-tab';
        @elseif ($errors->has('name') || $errors->has('email') || $errors->has('bio') || $errors->has('avatar'))
            activeTabId = 'settings-tab';
        @elseif (session('success'))
            activeTabId = 'settings-tab';
        @endif

        switchTab(activeTabId);
    });

    /**
     * Berpindah antar Tab halaman (Versi Tab Vertikal Sidebar)
     */
    function switchTab(tabId) {
        // Hilangkan kelas active dari semua tombol menu sidebar
        document.querySelectorAll('.profile-nav-item').forEach(function(btn) {
            btn.classList.remove('active');
        });
        
        // Hilangkan kelas active dari semua panel isi konten kanan
        document.querySelectorAll('.profile-tab-panel').forEach(function(panel) {
            panel.classList.remove('active');
        });
        
        // Tambahkan kelas active ke tombol menu terpilih
        document.getElementById(tabId).classList.add('active');
        
        // Dapatkan id panel yang cocok dan aktifkan
        const panelId = tabId.replace('-tab', '-panel');
        document.getElementById(panelId).classList.add('active');
    }

    /**
     * Melakukan preview secara instan ketika pengguna memilih file gambar baru
     */
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            // Validasi tipe file client-side
            const file = input.files[0];
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                alert('Tolong pilih file gambar dengan format jpeg, png, jpg, atau gif.');
                input.value = '';
                return;
            }
            
            // Validasi ukuran file client-side (10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('Ukuran file maksimal adalah 10MB.');
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                // Perbarui gambar pratinjau utama di sidebar
                const mainAvatar = document.querySelector('.profile-avatar-img');
                if (mainAvatar) {
                    mainAvatar.src = e.target.result;
                } else {
                    const placeholder = document.querySelector('.profile-avatar-placeholder');
                    if (placeholder) {
                        const parent = placeholder.parentNode;
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = 'Avatar';
                        img.className = 'profile-avatar-img';
                        parent.replaceChild(img, placeholder);
                    }
                }

                // Perbarui pratinjau di navbar jika elemennya ditemukan
                const navbarAvatar = document.querySelector('.navbar-avatar-img');
                if (navbarAvatar) {
                    navbarAvatar.src = e.target.result;
                    navbarAvatar.style.display = 'block';
                    const navbarInitial = document.querySelector('.navbar-avatar-initial');
                    if (navbarInitial) {
                        navbarInitial.style.display = 'none';
                    }
                }

                // Kirim form secara otomatis ke server agar langsung tersimpan di database
                const form = document.getElementById('profileForm');
                if (form) {
                    form.submit();
                }
            };
            reader.readAsDataURL(file);
        }
    }

    function openAvatarMenu() {
        const modal = document.getElementById('avatarMenuModal');
        modal.style.display = 'flex';
        setTimeout(() => modal.classList.add('show'), 10);
    }

    function closeAvatarMenu() {
        const modal = document.getElementById('avatarMenuModal');
        modal.classList.remove('show');
        setTimeout(() => modal.style.display = 'none', 250);
    }

    function triggerAvatarUpload() {
        closeAvatarMenu();
        document.getElementById('avatarInput').click();
    }

    function triggerAvatarDelete() {
        if (confirm('Apakah Anda yakin ingin menghapus foto profil Anda?')) {
            closeAvatarMenu();
            document.getElementById('deleteAvatarInput').value = '1';
            const form = document.getElementById('profileForm');
            if (form) {
                form.submit();
            }
        }
    }
</script>
@endpush
@endsection
