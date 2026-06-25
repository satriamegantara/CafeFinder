<style>
    .nav-links-desktop {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }
    .hamburger-menu {
        display: none;
        cursor: pointer;
        font-size: 1.25rem;
        color: var(--coffee-dark);
        padding: 0.5rem;
    }
    .mobile-nav {
        position: fixed;
        top: 0;
        right: -100%;
        width: 80%;
        max-width: 300px;
        height: 100vh;
        background: rgba(253, 251, 247, 0.98);
        backdrop-filter: blur(20px);
        z-index: 1000;
        transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 2rem;
        box-shadow: -10px 0 30px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    .mobile-nav.active {
        right: 0;
    }
    .nav-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background: rgba(0,0,0,0.2);
        backdrop-filter: blur(4px);
        z-index: 999;
        display: none;
    }
    .nav-overlay.active {
        display: block;
    }
    @media (max-width: 991px) {
        .nav-links-desktop {
            display: none;
        }
        .hamburger-menu {
            display: block;
        }
    }
    .mobile-nav-link {
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--coffee-dark);
        padding: 0.75rem 0;
        border-bottom: 1px solid rgba(74, 52, 42, 0.05);
    }
</style>

<nav style="background: rgba(253, 251, 247, 0.9); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 1px solid rgba(74, 52, 42, 0.06); padding: 1rem 0; position: sticky; top: 0; z-index: 100;">
    <div class="container">
        <div class="d-flex align-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="d-flex align-center gap-2" style="text-decoration: none;">
                <img src="{{ asset('icon.png') }}" alt="CafeFinder" style="width: 32px; height: 32px; object-fit: contain;">
                <span style="font-weight: 800; font-size: 1.25rem; color: var(--coffee-dark); letter-spacing: -0.03em;">CafeFinder</span>
            </a>

            <!-- Desktop Navigation -->
            <div class="nav-links-desktop">
                @if(auth()->guest() || !auth()->user()->isAdmin())
                    <a href="{{ route('cafes.index') }}" style="font-weight: 600; font-size: 0.9rem; color: var(--coffee-dark);">Jelajahi</a>
                @endif
                
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" style="font-weight: 600; font-size: 0.9rem; color: var(--coffee-dark);">Dashboard</a>
                    @endif
                    <a href="{{ route('favorites.index') }}" style="font-weight: 600; font-size: 0.9rem; color: var(--coffee-dark);">Bookmarks</a>
                    <a href="{{ route('profile.index') }}" class="btn btn-primary btn-sm" style="background: var(--coffee-dark); border-radius: 50px; padding: 0.5rem 1.25rem;">
                        {{ auth()->user()->name }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--coffee-dark);"><i class="fas fa-sign-out-alt"></i></button>
                    </form>
                @else
                    <a href="{{ route('login') }}" style="font-weight: 600; font-size: 0.9rem; color: var(--coffee-dark);">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm" style="background: var(--coffee-dark); border-radius: 50px;">Daftar</a>
                @endauth
            </div>

            <!-- Hamburger Button (Mobile) -->
            <div class="hamburger-menu" id="navToggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Navigation Drawer -->
<div class="nav-overlay" id="navOverlay"></div>
<div class="mobile-nav" id="mobileNav">
    <div class="d-flex justify-between align-center">
        <span style="font-weight: 800; color: var(--coffee-dark);">Menu</span>
        <i class="fas fa-times" id="navClose" style="cursor: pointer; padding: 0.5rem;"></i>
    </div>
    
    <a href="{{ route('home') }}" class="mobile-nav-link">Beranda</a>
    @if(auth()->guest() || !auth()->user()->isAdmin())
        <a href="{{ route('cafes.index') }}" class="mobile-nav-link">Jelajahi Kafe</a>
    @endif
    
    @auth
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="mobile-nav-link">Admin Dashboard</a>
        @endif
        <a href="{{ route('favorites.index') }}" class="mobile-nav-link">Halaman Favorit</a>
        <a href="{{ route('profile.index') }}" class="mobile-nav-link">Profil Saya</a>
        <form action="{{ route('logout') }}" method="POST" style="margin-top: auto;">
            @csrf
            <button type="submit" class="btn btn-danger" style="width: 100%; border-radius: 12px;">Keluar</button>
        </form>
    @else
        <div style="margin-top: auto; display: flex; flex-direction: column; gap: 1rem;">
            <a href="{{ route('login') }}" class="btn btn-secondary" style="width: 100%; border-radius: 12px;">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-primary" style="width: 100%; border-radius: 12px; background: var(--coffee-dark);">Daftar Sekarang</a>
        </div>
    @endauth
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('navToggle');
        const close = document.getElementById('navClose');
        const nav = document.getElementById('mobileNav');
        const overlay = document.getElementById('navOverlay');

        function toggleNav() {
            const isActive = nav.classList.toggle('active');
            overlay.classList.toggle('active');
            
            if (isActive) {
                const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
                document.body.style.paddingRight = `${scrollbarWidth}px`;
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.paddingRight = '';
                document.body.style.overflow = '';
            }
        }

        if(toggle) toggle.addEventListener('click', toggleNav);
        if(close) close.addEventListener('click', toggleNav);
        if(overlay) overlay.addEventListener('click', toggleNav);
    });
</script>