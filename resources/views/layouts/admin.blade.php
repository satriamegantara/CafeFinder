<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - CafeFinder')</title>
    <link rel="icon" type="image/png" href="{{ asset('icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <style>
        :root {
            --primary: #4A342A;
            --primary-light: #6B4E3D;
            --primary-dark: #2D1F18;
            --secondary: #F5F1EA;
            --white: #FFFFFF;
            --gray-50: #FAFAF9;
            --gray-100: #F5F5F4;
            --gray-200: #E7E5E3;
            --gray-300: #D6D3D1;
            --gray-400: #A8A29E;
            --gray-500: #78716C;
            --gray-600: #57534E;
            --gray-700: #44403C;
            --gray-800: #292524;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --sidebar-width: 280px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--gray-100);
            color: var(--gray-700);
            line-height: 1.6;
            display: flex;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            color: var(--gray-800);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* Sidebar Responsiveness */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--white);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            border-right: 1px solid var(--gray-200);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 1.75rem;
            border-bottom: 1px solid var(--gray-100);
        }

        .sidebar-brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-brand-icon i {
            font-size: 1.25rem;
            color: var(--white);
        }

        .sidebar-brand span {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--gray-800);
        }

        .sidebar-nav {
            flex: 1;
            padding: 1rem 0;
        }

        .sidebar-section {
            padding: 0.5rem 1rem;
            margin-bottom: 0.5rem;
        }

        .sidebar-section-title {
            font-size: 0.6875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--gray-500);
            margin-bottom: 0.5rem;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.875rem 1.25rem;
            color: var(--gray-600);
            border-radius: 12px;
            margin: 0.125rem 0.75rem;
            transition: all 0.2s;
            font-weight: 600;
        }

        .sidebar-nav a:hover {
            background: var(--secondary);
            color: var(--primary);
        }

        .sidebar-nav a.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: var(--white);
            box-shadow: 0 4px 14px 0 rgba(74, 52, 42, 0.4);
        }

        .sidebar-nav a i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }

        .sidebar-footer {
            padding: 1.25rem;
            border-top: 1px solid var(--gray-100);
            background: var(--gray-50);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.75rem;
            border-radius: 12px;
            background: var(--white);
            border: 1px solid var(--gray-100);
        }

        .sidebar-user-avatar {
            width: 42px;
            height: 42px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: 1rem;
        }

        .sidebar-user-info {
            flex: 1;
        }

        .sidebar-user-name {
            font-weight: 600;
            color: var(--gray-800);
            font-size: 0.9375rem;
        }

        .sidebar-user-role {
            font-size: 0.75rem;
            color: var(--gray-500);
        }

        .sidebar-user-actions {
            display: flex;
            gap: 0.25rem;
        }

        .sidebar-user-actions a {
            padding: 0.5rem;
            border-radius: 8px;
            color: var(--gray-500);
            transition: all 0.2s;
        }

        .sidebar-user-actions a:hover {
            background: var(--gray-100);
            color: var(--danger);
        }

        /* Main Content Responsiveness */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
            transition: all 0.3s;
        }

        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
                padding: 1.5rem;
                padding-top: 5rem;
            }
        }

        .mobile-header {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 64px;
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            padding: 0 1.25rem;
            align-items: center;
            justify-content: space-between;
            z-index: 900;
        }

        @media (max-width: 1024px) {
            .mobile-header {
                display: flex;
            }
        }

        .hamburger {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: var(--primary);
            cursor: pointer;
            border-radius: 8px;
            background: var(--gray-50);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(45, 31, 24, 0.4);
            backdrop-filter: blur(4px);
            z-index: 950;
        }

        .sidebar-overlay.show {
            display: block;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        @media (max-width: 640px) {
            .top-bar {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 1.5rem !important;
            }
            .page-actions {
                width: 100%;
            }
        }

        .page-title {
            font-size: 1.75rem;
            margin-bottom: 0.375rem;
        }

        @media (max-width: 640px) {
            .page-title {
                font-size: 1.5rem;
            }
        }

        .page-description {
            color: var(--gray-500);
            font-size: 0.9375rem;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            font-size: 0.9375rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: var(--white);
            box-shadow: 0 4px 14px 0 rgba(74, 52, 42, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px 0 rgba(74, 52, 42, 0.5);
        }

        .btn-secondary {
            background: var(--white);
            color: var(--primary);
            border: 1.5px solid var(--gray-200);
        }

        .btn-secondary:hover {
            border-color: var(--primary);
            background: var(--secondary);
        }

        .btn-ghost {
            background: transparent;
            color: var(--gray-600);
        }

        .btn-ghost:hover {
            background: var(--gray-100);
            color: var(--gray-800);
        }

        .btn-danger {
            background: var(--danger);
            color: var(--white);
        }

        .btn-danger:hover {
            background: #DC2626;
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8125rem;
        }

        .btn-icon {
            width: 40px;
            height: 40px;
            padding: 0;
            border-radius: 12px;
        }

        .actions {
            display: flex;
            gap: 0.5rem;
        }

        /* Cards */
        .container {
            max-width: 1400px;
        }

        .card {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--gray-100);
            overflow: hidden;
            transition: all 0.3s;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Stats Grid Responsiveness */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        .stat-card {
            background: var(--white);
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid var(--gray-100);
            transition: all 0.3s;
        }

        .stat-card:hover {
            border-color: var(--gray-200);
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.06);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 1rem;
        }

        .stat-icon.primary {
            background: linear-gradient(135deg, rgba(74, 52, 42, 0.15) 0%, rgba(74, 52, 42, 0.08) 100%);
            color: var(--primary);
        }

        .stat-icon.success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(16, 185, 129, 0.08) 100%);
            color: var(--success);
        }

        .stat-icon.warning {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(245, 158, 11, 0.08) 100%);
            color: var(--warning);
        }

        .stat-icon.danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(239, 68, 68, 0.08) 100%);
            color: var(--danger);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gray-800);
            line-height: 1;
            margin-bottom: 0.375rem;
        }

        .stat-label {
            color: var(--gray-500);
            font-size: 0.875rem;
        }

        /* Forms */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--gray-700);
            font-size: 0.875rem;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1.5px solid var(--gray-200);
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9375rem;
            transition: all 0.2s;
            background: var(--white);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(74, 52, 42, 0.08);
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            padding: 0.625rem 0.875rem;
            background: var(--gray-50);
            border-radius: 10px;
            transition: all 0.2s;
        }

        .form-check:hover {
            background: var(--gray-100);
        }

        .form-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            border-radius: 6px;
            accent-color: var(--primary);
        }

        /* Alerts */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 14px;
            margin-bottom: 1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
            color: #DC2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.375rem 0.875rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.12);
            color: #059669;
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.12);
            color: #D97706;
        }

        .badge-danger {
            background: rgba(239, 68, 68, 0.12);
            color: #DC2626;
        }

        .badge-primary {
            background: rgba(74, 52, 42, 0.1);
            color: var(--primary);
        }

        .badge-neutral {
            background: var(--gray-100);
            color: var(--gray-600);
        }

        /* Tables */
        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table th {
            padding: 1rem 1.25rem;
            text-align: left;
            background: var(--gray-50);
            font-weight: 600;
            color: var(--gray-600);
            font-size: 0.8125rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--gray-100);
        }

        .table th:first-child {
            border-radius: 14px 0 0 14px;
        }

        .table th:last-child {
            border-radius: 0 14px 14px 0;
        }

        .table td {
            padding: 1.25rem;
            border-bottom: 1px solid var(--gray-100);
        }

        .table tbody tr {
            transition: background 0.2s;
        }
        .table tbody tr:hover {
            background: var(--gray-50);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Tables Responsiveness Overlay */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 1rem;
            border-radius: 14px;
            background: var(--white);
        }

        /* Final UI Tweak for mobile buttons */
        @media (max-width: 640px) {
            .btn { width: 100%; margin-bottom: 0.5rem; }
            .btn-sm { width: auto; margin-bottom: 0; }
            .actions { flex-direction: column; width: 100%; }
        }

        /* Pagination */
        /* Pagination Styles (Clean Version) */
        .pagination-container {
            margin-top: 2rem;
            text-align: center;
        }

        .pagination-info {
            font-size: 0.75rem;
            color: var(--gray-500);
            margin-bottom: 1rem;
            font-weight: 500;
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 0.875rem;
            border-radius: 10px !important;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--gray-600);
            background: var(--white);
            border: 1px solid var(--gray-200);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .page-link:hover {
            background: var(--gray-50);
            color: var(--primary);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: var(--white);
            border-color: var(--primary);
            box-shadow: 0 4px 10px rgba(74, 52, 42, 0.2);
        }

        .page-item.disabled .page-link {
            background: var(--gray-50);
            color: var(--gray-300);
            border-color: var(--gray-200);
            pointer-events: none;
        }

        /* Search Bar */
        .search-bar {
            display: flex;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .search-bar input,
        .search-bar select {
            padding: 0.75rem 1rem;
            border: 1.5px solid var(--gray-200);
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9375rem;
            transition: all 0.2s;
            background: var(--white);
        }

        .search-bar input {
            flex: 1;
            min-width: 200px;
        }

        .search-bar select {
            min-width: 140px;
        }

        .search-bar input:focus,
        .search-bar select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(74, 52, 42, 0.08);
        }

        /* Utility */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2.5rem;
        }

        .top-bar form.search-bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .d-flex {
            display: flex;
        }

        .align-center {
            align-items: center;
        }

        .justify-between {
            justify-content: space-between;
        }

        .gap-2 {
            gap: 1rem;
        }

        .gap-3 {
            gap: 1.5rem;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <header class="mobile-header">
        <div class="hamburger" id="hamburgerBtn">
            <i class="fas fa-bars"></i>
        </div>
        <div style="font-weight: 800; color: var(--primary); font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;">
            <img src="{{ asset('icon.png') }}" alt="Logo" style="height: 24px;">
            <span>CafeFinder</span>
        </div>
        <div style="width: 40px;"></div> {{-- Spacer --}}
    </header>

    <aside class="sidebar" id="mainSidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <img src="{{ asset('icon.png') }}" alt="CafeFinder"
                    style="width: 100%; height: 100%; object-fit: contain;">
            </div>
            <span>CafeFinder</span>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section">
                <div class="sidebar-section-title">Menu Utama</div>
            </div>
            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                Dashboard
            </a>
            <a href="{{ route('admin.cafes.index') }}"
                class="{{ request()->routeIs('admin.cafes.*') ? 'active' : '' }}">
                <i class="fas fa-store"></i>
                Kelola Kafe
            </a>
            <a href="{{ route('admin.reviews.index') }}"
                class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <i class="fas fa-star"></i>
                Kelola Review
            </a>
            <a href="{{ route('admin.users.index') }}"
                class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                Kelola User
            </a>
            <a href="{{ route('admin.reports.index') }}"
                class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                Laporan
            </a>

            <div style="flex: 1;"></div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Aksi</div>
            </div>
            <a href="{{ route('home') }}">
                <i class="fas fa-external-link-alt"></i>
                Lihat Website
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                    <div class="sidebar-user-role">Administrator</div>
                </div>
                <div class="sidebar-user-actions">
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </aside>

    <main class="main-content">
        <div class="top-bar">
            <div class="page-header">
                <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                <p class="page-description">@yield('page-description', 'Selamat datang di panel admin CafeFinder')</p>
            </div>
            <div class="page-actions">
                @yield('page-actions')
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Sidebar Toggle Logic (Mobile)
            const hamburger = document.getElementById('hamburgerBtn');
            const sidebar = document.getElementById('mainSidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (hamburger && sidebar && overlay) {
                hamburger.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                    overlay.classList.toggle('show');
                    document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
                });

                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                    document.body.style.overflow = '';
                });
            }

            // Alert Auto-Hide
            document.querySelectorAll('.alert').forEach(function (alert) {
                setTimeout(function () {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    alert.style.transition = 'all 0.3s ease';
                    setTimeout(function () { alert.remove(); }, 300);
                }, 5000);
            });
        });

        function confirmDelete(message) {
            return confirm(message || 'Apakah Anda yakin ingin menghapus data ini?');
        }
    </script>
    @stack('scripts')
</body>

</html>