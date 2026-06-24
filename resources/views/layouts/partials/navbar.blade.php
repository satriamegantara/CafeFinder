<nav
    style="background: rgba(253, 251, 247, 0.9); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 1px solid rgba(74, 52, 42, 0.06); padding: 1.25rem 0; position: sticky; top: 0; z-index: 100; transition: all 0.3s;">
    <div class="container">
        <div class="d-flex align-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="d-flex align-center gap-2" style="text-decoration: none;">
                <div
                    style="width: 40px; height: auto; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    <img src="{{ asset('icon.png') }}" alt="CafeFinder"
                        style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <span
                    style="font-weight: 800; font-size: 1.35rem; color: var(--coffee-dark); letter-spacing: -0.03em;">CafeFinder</span>
            </a>

            <!-- Navigation Links -->
            <div class="d-flex align-center gap-4">
                <a href="{{ route('cafes.index') }}"
                    style="font-weight: 600; font-size: 0.9375rem; color: var(--coffee-dark); transition: all 0.2s;"
                    onmouseover="this.style.opacity='0.75'" onmouseout="this.style.opacity='1'">
                    Jelajahi
                </a>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            style="font-weight: 600; font-size: 0.9375rem; color: var(--coffee-dark); transition: all 0.2s;"
                            onmouseover="this.style.opacity='0.75'" onmouseout="this.style.opacity='1'">
                            Dashboard
                        </a>
                    @endif

                    <!-- User Actions -->
                    <div class="d-flex align-center gap-3"
                        style="margin-left: 0.75rem; padding-left: 1.25rem; border-left: 1.5px solid rgba(74, 52, 42, 0.1);">
                        <a href="{{ route('favorites.index') }}"
                            style="color: var(--coffee-dark); opacity: 0.8; transition: opacity 0.2s; padding: 0.5rem;"
                            onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'" title="Bookmarks">
                            <i class="far fa-bookmark" style="font-size: 1.05rem;"></i>
                        </a>
                        <a href="{{ route('profile.index') }}" style="text-decoration: none; display: flex; align-items: center; position: relative;" title="Profil Saya ({{ auth()->user()->name }})">
                            @if(auth()->user()->avatar)
                                <img src="{{ asset(auth()->user()->avatar) }}" 
                                     alt="{{ auth()->user()->name }}" 
                                     class="navbar-avatar-img" 
                                     style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; box-shadow: 0 4px 10px rgba(74, 52, 42, 0.15); border: 2px solid rgba(74, 52, 42, 0.12);">
                            @else
                                <div class="navbar-avatar-initial" 
                                     style="width: 36px; height: 36px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--white); font-weight: 700; font-size: 0.875rem; box-shadow: 0 4px 10px rgba(74, 52, 42, 0.15);">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            @endif
                        </a>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-ghost btn-sm"
                                style="padding: 0.5rem; color: var(--coffee-dark); min-width: auto;" title="Log Out">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Guest Actions -->
                    <div class="d-flex align-center gap-3"
                        style="margin-left: 0.75rem; padding-left: 1.25rem; border-left: 1.5px solid rgba(74, 52, 42, 0.1);">
                        <a href="{{ route('login') }}" class="btn btn-ghost btn-sm"
                            style="font-weight: 600; color: var(--coffee-dark); padding: 0.5rem 1rem;">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm"
                            style="background: var(--coffee-dark); color: var(--white); border-radius: 9999px; padding: 0.6rem 1.35rem; font-weight: 600; font-size: 0.875rem; box-shadow: 0 4px 12px rgba(37, 23, 16, 0.15);">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>