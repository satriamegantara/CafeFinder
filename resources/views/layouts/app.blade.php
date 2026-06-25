<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CafeFinder')</title>
    <link rel="icon" type="image/png" href="{{ asset('icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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

            /* Redesign Color tokens */
            --bg-cream: #FDFBF7;
            --latte-light: #F5F1EA;
            --latte-medium: #E6D7CD;
            --latte-deep: #D9C4B7;
            --coffee-dark: #3C261A;
            --coffee-darker: #251710;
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
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-cream);
            color: var(--gray-700);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            position: relative;
            z-index: 0;
        }

        /* Cafe Theme Background (Latte Swirls + Floating Beans) */
        .bg-cafe-theme {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
            overflow: hidden;
            background-color: var(--bg-cream);
        }

        /* Floating Coffee Bean Silhouettes */
        .coffee-bean {
            position: absolute;
            width: var(--size, 40px);
            height: var(--size, 40px);
            /* SVG of a coffee bean silhouette */
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%233C261A'%3E%3Cpath d='M12,2C6.48,2 2,6.48 2,12C2,17.52 6.48,22 12,22C17.52,22 22,17.52 22,12C22,6.48 17.52,2 12,2ZM13.21,18.51C10.11,17.44 9.07,13.63 8.93,12.68L10.39,11.22C10.53,12.16 11.57,15.97 14.67,17.04L13.21,18.51ZM16.28,13.83L14.82,15.29C14.68,14.35 13.64,10.54 10.54,9.47L12,8.01C15.1,9.08 16.14,12.89 16.28,13.83Z'/%3E%3C/svg%3E");
            background-size: contain;
            background-repeat: no-repeat;
            opacity: 0;
            animation: floatSilhouette var(--duration, 20s) ease-in-out infinite;
            animation-delay: var(--delay, 0s);
            bottom: -80px;
            filter: drop-shadow(0px 10px 15px rgba(60, 38, 26, 0.1));
        }

        .bean-1 { left: 5%; --size: 60px; --duration: 25s; --delay: 0s; --rot-start: 15deg; --rot-end: 180deg; }
        .bean-2 { left: 20%; --size: 40px; --duration: 22s; --delay: -5s; --rot-start: -20deg; --rot-end: -200deg; }
        .bean-3 { left: 35%; --size: 80px; --duration: 30s; --delay: -12s; --rot-start: 45deg; --rot-end: 220deg; }
        .bean-4 { left: 50%; --size: 50px; --duration: 24s; --delay: -2s; --rot-start: -35deg; --rot-end: 145deg; }
        .bean-5 { left: 65%; --size: 70px; --duration: 28s; --delay: -18s; --rot-start: 60deg; --rot-end: -120deg; }
        .bean-6 { left: 80%; --size: 45px; --duration: 20s; --delay: -8s; --rot-start: 10deg; --rot-end: 300deg; }
        .bean-7 { left: 95%; --size: 65px; --duration: 26s; --delay: -15s; --rot-start: -10deg; --rot-end: -180deg; }

        @keyframes floatSilhouette {
            0% { transform: translateY(0) rotate(var(--rot-start)); opacity: 0; }
            15% { opacity: 0.08; }
            85% { opacity: 0.08; }
            100% { transform: translateY(-120vh) rotate(var(--rot-end)); opacity: 0; }
        }


        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            color: var(--coffee-dark);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 50px;
            font-family: 'Plus Jakarta Sans', sans-serif;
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

        .btn-lg {
            padding: 1rem 2rem;
            font-size: 1rem;
        }

        .btn-icon {
            width: 40px;
            height: 40px;
            padding: 0;
            border-radius: 12px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .card {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--gray-100);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card:hover {
            border-color: var(--gray-200);
        }

        .card-body {
            padding: 1.5rem;
        }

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
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.9375rem;
            transition: all 0.2s;
            background: var(--white);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(74, 52, 42, 0.08);
        }

        .form-control::placeholder {
            color: var(--gray-400);
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .form-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            border-radius: 6px;
            accent-color: var(--primary);
        }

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

        /* Pagination Styles (Clean Version) */
        .pagination-container {
            margin-top: 3rem;
            text-align: center;
        }

        .pagination-info {
            font-size: 0.8125rem;
            color: var(--gray-500);
            margin-bottom: 1.25rem;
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
            min-width: 40px;
            height: 40px;
            padding: 0 0.875rem;
            border-radius: 12px !important;
            font-size: 0.875rem;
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
            box-shadow: 0 4px 12px rgba(74, 52, 42, 0.2);
        }

        .page-item.disabled .page-link {
            background: var(--gray-50);
            color: var(--gray-300);
            border-color: var(--gray-200);
            pointer-events: none;
        }

        .section {
            padding: 5rem 0;
        }

        .section-sm {
            padding: 3rem 0;
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: var(--gray-500);
        }

        .mb-1 {
            margin-bottom: 0.5rem;
        }

        .mb-2 {
            margin-bottom: 1rem;
        }

        .mb-3 {
            margin-bottom: 1.5rem;
        }

        .mb-4 {
            margin-bottom: 2rem;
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

        .gap-1 {
            gap: 0.5rem;
        }

        .gap-2 {
            gap: 1rem;
        }

        .gap-3 {
            gap: 1.5rem;
        }

        .gap-4 {
            gap: 2rem;
        }

        .fade-in {
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Chatbot Styles */
        .chatbot-bubble {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 8px 24px rgba(74, 52, 42, 0.35);
            z-index: 9999;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .chatbot-bubble:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 12px 30px rgba(74, 52, 42, 0.45);
        }

        .chatbot-window {
            position: fixed;
            bottom: 96px;
            right: 24px;
            width: 380px;
            max-width: calc(100vw - 48px);
            height: 480px;
            background: var(--white);
            border-radius: 24px;
            box-shadow: 0 12px 40px rgba(74, 52, 42, 0.15);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid rgba(74, 52, 42, 0.08);
            transform: translateY(20px);
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .chatbot-window.active {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        .chatbot-header {
            background: var(--coffee-dark);
            color: var(--white);
            padding: 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .chatbot-header-title {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-weight: 700;
            font-size: 1.05rem;
        }

        .chatbot-close {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
            font-size: 1.1rem;
            transition: color 0.2s;
        }

        .chatbot-close:hover {
            color: var(--white);
        }

        .chatbot-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            background: var(--bg-cream);
        }

        .chat-msg {
            max-width: 85%;
            padding: 0.75rem 1rem;
            border-radius: 18px;
            font-size: 0.875rem;
            line-height: 1.45;
            white-space: pre-wrap;
        }

        .chat-msg.bot {
            background: var(--white);
            color: var(--coffee-dark);
            align-self: flex-start;
            border-top-left-radius: 4px;
            border: 1px solid rgba(74, 52, 42, 0.05);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.01);
        }

        .chat-msg.user {
            background: var(--primary);
            color: var(--white);
            align-self: flex-end;
            border-top-right-radius: 4px;
            box-shadow: 0 4px 10px rgba(74, 52, 42, 0.15);
        }

        .chat-msg a {
            color: var(--primary-light);
            text-decoration: underline;
            font-weight: 700;
        }

        .chat-msg.user a {
            color: var(--secondary);
        }

        .chatbot-suggestions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            background: var(--bg-cream);
            border-top: 1px solid rgba(74, 52, 42, 0.03);
        }

        .chatbot-sug-pill {
            background: var(--white);
            border: 1px solid rgba(74, 52, 42, 0.1);
            color: var(--coffee-dark);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.45rem 0.85rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .chatbot-sug-pill:hover {
            background: var(--latte-light);
            border-color: var(--primary);
            color: var(--primary);
        }

        .chatbot-input-area {
            display: flex;
            padding: 0.85rem 1.25rem;
            background: var(--white);
            border-top: 1px solid rgba(74, 52, 42, 0.06);
            gap: 0.75rem;
            align-items: center;
        }

        .chatbot-input {
            flex: 1;
            border: none;
            font-size: 0.875rem;
            font-family: inherit;
            color: var(--coffee-dark);
            outline: none;
        }

        .chatbot-input::placeholder {
            color: var(--gray-400);
        }

        .chatbot-send-btn {
            background: var(--primary);
            color: var(--white);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 10px rgba(74, 52, 42, 0.15);
        }

        .chatbot-send-btn:hover {
            background: var(--coffee-dark);
            transform: scale(1.05);
        }

        .chatbot-send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .typing-indicator {
            display: flex;
            gap: 0.25rem;
            padding: 0.75rem 1rem;
            background: var(--white);
            border-radius: 18px;
            border-top-left-radius: 4px;
            align-self: flex-start;
            border: 1px solid rgba(74, 52, 42, 0.05);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.01);
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            background: var(--primary-light);
            border-radius: 50%;
            animation: bounce 1.4s infinite ease-in-out both;
        }

        .typing-dot:nth-child(1) {
            animation-delay: -0.32s;
        }

        .typing-dot:nth-child(2) {
            animation-delay: -0.16s;
        }

        @keyframes bounce {

            0%,
            80%,
            100% {
                transform: scale(0);
            }

            40% {
                transform: scale(1.0);
            }
        }

        /* Chatbot responsive */
        @media (max-width: 640px) {
            .chatbot-window {
                bottom: 88px;
                right: 12px;
                left: 12px;
                width: auto;
                max-width: none;
                height: calc(100vh - 140px);
                max-height: 560px;
                border-radius: 18px;
            }

            .chatbot-bubble {
                bottom: 16px;
                right: 16px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    @if(request()->is('cafes*'))
    <div class="bg-cafe-theme">
        <!-- Floating Coffee Bean Silhouettes -->
        <div class="coffee-bean bean-1"></div>
        <div class="coffee-bean bean-2"></div>
        <div class="coffee-bean bean-3"></div>
        <div class="coffee-bean bean-4"></div>
        <div class="coffee-bean bean-5"></div>
        <div class="coffee-bean bean-6"></div>
        <div class="coffee-bean bean-7"></div>
    </div>
    @endif
    @include('layouts.partials.navbar')

    <main class="fade-in">
        @if(session('success'))
            <div class="container" style="margin-top: 1.5rem;">
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container" style="margin-top: 1.5rem;">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer style="background: var(--coffee-darker); padding: 4.5rem 0 3rem; margin-top: 5rem; color: var(--white);">
        <div class="container">
            <div
                style="display: flex; justify-content: space-between; align-items: flex-start; gap: 3rem; flex-wrap: wrap; margin-bottom: 3rem;">
                <div style="flex: 1; min-width: 280px;">
                    <div class="d-flex align-center gap-2" style="margin-bottom: 1.25rem;">
                        <div
                            style="width: 42px; height: 42px; background-color: #FFFFFF; border-radius: 12px; display: flex; align-items: center; justify-content: center; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                            <img src="{{ asset('icon.png') }}" alt="CafeFinder"
                                style="width: 100%; height: 100%; object-fit: contain; padding: 5px;">
                        </div>
                        <span
                            style="font-weight: 800; font-size: 1.5rem; color: var(--white); letter-spacing: -0.03em;">CafeFinder</span>
                    </div>
                    <p
                        style="color: var(--gray-300); font-size: 0.95rem; max-width: 360px; line-height: 1.7; margin-bottom: 1.5rem;">
                        Menghubungkan pecinta kopi dengan ruang terbaik di Indonesia. Temukan kafe ternyaman untuk
                        nugas, kumpul, dan berkreasi.
                    </p>
                    <div style="display: flex; gap: 0.75rem;">
                        <a href=""
                            style="width: 40px; height: 40px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--gray-300); transition: all 0.3s ease; text-decoration: none;"
                            onmouseover="this.style.background='rgba(255,255,255,0.12)'; this.style.color='var(--white)'; this.style.borderColor='rgba(255,255,255,0.2)';"
                            onmouseout="this.style.background='rgba(255,255,255,0.06)'; this.style.color='var(--gray-300)'; this.style.borderColor='rgba(255,255,255,0.1)';">
                            <i class="fas fa-share-alt"></i>
                        </a>
                        <a href="https://www.instagram.com/pancarws?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="
                            style="width: 40px; height: 40px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--gray-300); transition: all 0.3s ease; text-decoration: none;"
                            onmouseover="this.style.background='rgba(255,255,255,0.12)'; this.style.color='var(--white)'; this.style.borderColor='rgba(255,255,255,0.2)';"
                            onmouseout="this.style.background='rgba(255,255,255,0.06)'; this.style.color='var(--gray-300)'; this.style.borderColor='rgba(255,255,255,0.1)';">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.instagram.com/pancarws?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="
                            style="width: 40px; height: 40px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--gray-300); transition: all 0.3s ease; text-decoration: none;"
                            onmouseover="this.style.background='rgba(255,255,255,0.12)'; this.style.color='var(--white)'; this.style.borderColor='rgba(255,255,255,0.2)';"
                            onmouseout="this.style.background='rgba(255,255,255,0.06)'; this.style.color='var(--gray-300)'; this.style.borderColor='rgba(255,255,255,0.1)';">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
                <div style="min-width: 200px;">
                    <h4
                        style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--white); margin-bottom: 1.25rem; opacity: 0.9;">
                        Quick Links</h4>
                    <div style="display: flex; flex-direction: column; gap: 0.65rem;">
                        <a href="/"
                            style="color: var(--gray-300); font-size: 0.9rem; text-decoration: none; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 0.5rem;"
                            onmouseover="this.style.color='var(--white)'; this.style.paddingLeft='5px';"
                            onmouseout="this.style.color='var(--gray-300)'; this.style.paddingLeft='0';">
                            <i class="fas fa-home" style="font-size: 0.7rem; opacity: 0.5;"></i> Home
                        </a>
                        <a href="/cafes"
                            style="color: var(--gray-300); font-size: 0.9rem; text-decoration: none; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 0.5rem;"
                            onmouseover="this.style.color='var(--white)'; this.style.paddingLeft='5px';"
                            onmouseout="this.style.color='var(--gray-300)'; this.style.paddingLeft='0';">
                            <i class="fas fa-store" style="font-size: 0.7rem; opacity: 0.5;"></i> Explore Cafes
                        </a>
                        <a href="/favorit"
                            style="color: var(--gray-300); font-size: 0.9rem; text-decoration: none; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 0.5rem;"
                            onmouseover="this.style.color='var(--white)'; this.style.paddingLeft='5px';"
                            onmouseout="this.style.color='var(--gray-300)'; this.style.paddingLeft='0';">
                            <i class="fas fa-heart" style="font-size: 0.7rem; opacity: 0.5;"></i> Favorites
                        </a>
                    </div>
                </div>
                <div style="min-width: 200px;">
                    <h4
                        style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--white); margin-bottom: 1.25rem; opacity: 0.9;">
                        Contact</h4>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <span
                            style="color: var(--gray-300); font-size: 0.9rem; display: inline-flex; align-items: flex-start; gap: 0.6rem;">
                            <i class="fas fa-envelope" style="font-size: 0.8rem; margin-top: 0.2rem; opacity: 0.5;"></i>
                            <a href="mailto:admin@cafefinder.com"
                                style="color: var(--gray-300)">admin@cafefinder.com</a>
                        </span>
                        <span
                            style="color: var(--gray-300); font-size: 0.9rem; display: inline-flex; align-items: flex-start; gap: 0.6rem;">
                            <i class="fas fa-map-marker-alt"
                                style="font-size: 0.8rem; margin-top: 0.2rem; opacity: 0.5;"></i>
                            Jawa Tengah, Indonesia
                        </span>
                    </div>
                </div>
            </div>
            <div
                style="border-top: 1px solid rgba(255,255,255,0.07); padding-top: 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <p style="color: var(--gray-400); font-size: 0.8125rem;">&copy; {{ date('Y') }} CafeFinder. All rights
                    reserved.</p>
                <div
                    style="display: flex; align-items: center; gap: 0.4rem; color: var(--gray-400); font-size: 0.8125rem;">
                    Made with <i class="fas fa-coffee" style="color: var(--secondary); margin: 0 0.2rem;"></i> for
                    coffee lovers
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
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
    <!-- Chatbot Widget -->
    <div class="chatbot-bubble" id="chatbotBubble" title="Tanya Asisten CafeFinder">
        <i class="fas fa-comments" style="font-size: 1.5rem;"></i>
    </div>

    <div class="chatbot-window" id="chatbotWindow">
        <div class="chatbot-header">
            <div class="chatbot-header-title">
                <img src="{{ asset('icon.png') }}" alt="CafeFinder" style="width: 24px; height: 24px; object-fit: contain;">
                <span>Asisten CafeFinder</span>
            </div>
            <button class="chatbot-close" id="chatbotClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="chatbot-messages" id="chatbotMessages">
            <div class="chat-msg bot">Halo! Saya adalah Asisten virtual CafeFinder. ☕

Saya bisa membantu Anda mencari kafe terbaik di Purwokerto dan Purbalingga berdasarkan fasilitas, vibe, atau anggaran. Ada yang ingin Anda tanyakan?</div>
        </div>
        <div class="chatbot-suggestions">
            <button class="chatbot-sug-pill" onclick="sendSuggestion('Kafe buat nugas di Purwokerto')">💻 Kafe buat nugas</button>
            <button class="chatbot-sug-pill" onclick="sendSuggestion('Kafe aesthetic dengan WiFi cepat')">✨ Kafe aesthetic & WiFi</button>
            <button class="chatbot-sug-pill" onclick="sendSuggestion('Kafe murah di Purbalingga')">💰 Kafe murah</button>
            <button class="chatbot-sug-pill" onclick="sendSuggestion('Kafe live music')">🎵 Live Music</button>
        </div>
        <div class="chatbot-input-area">
            <input type="text" class="chatbot-input" id="chatbotInput" placeholder="Tulis pesan Anda di sini..." autocomplete="off">
            <button class="chatbot-send-btn" id="chatbotSendBtn">
                <i class="fas fa-paper-plane" style="font-size: 0.9rem;"></i>
            </button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bubble = document.getElementById('chatbotBubble');
            const windowEl = document.getElementById('chatbotWindow');
            const closeBtn = document.getElementById('chatbotClose');
            const inputEl = document.getElementById('chatbotInput');
            const sendBtn = document.getElementById('chatbotSendBtn');
            const messagesContainer = document.getElementById('chatbotMessages');

            // Toggle window
            bubble.addEventListener('click', function() {
                windowEl.classList.toggle('active');
                if (windowEl.classList.contains('active')) {
                    inputEl.focus();
                }
            });

            closeBtn.addEventListener('click', function() {
                windowEl.classList.remove('active');
            });

            // Send message on click/enter
            sendBtn.addEventListener('click', sendMessage);
            inputEl.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });

            function sendMessage() {
                const text = inputEl.value.trim();
                if (!text) return;

                // Add user message
                appendMessage(text, 'user');
                inputEl.value = '';

                // Show typing indicator
                showTypingIndicator();

                // Send request
                fetch('/api/chatbot', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ message: text })
                })
                .then(res => res.json())
                .then(data => {
                    removeTypingIndicator();
                    if (data && data.reply) {
                        appendMessage(data.reply, 'bot');
                    } else {
                        appendMessage('Maaf, sepertinya terjadi kesalahan. Silakan coba lagi nanti.', 'bot');
                    }
                })
                .catch(err => {
                    console.error(err);
                    removeTypingIndicator();
                    appendMessage('Maaf, terjadi gangguan koneksi. Silakan periksa jaringan Anda.', 'bot');
                });
            }

            function appendMessage(text, sender) {
                // Remove typing indicator if any before adding new message
                removeTypingIndicator();

                const msgDiv = document.createElement('div');
                msgDiv.className = `chat-msg ${sender}`;
                
                // Convert markdown style links [title](url) to HTML links
                let formattedText = text;
                const linkRegex = /\[([^\]]+)\]\(([^)]+)\)/g;
                formattedText = formattedText.replace(linkRegex, '<a href="$2">$1</a>');
                
                // Convert bold text *text* or **text** to HTML bold
                formattedText = formattedText.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
                formattedText = formattedText.replace(/\*([^*]+)\*/g, '<strong>$1</strong>');

                msgDiv.innerHTML = formattedText;
                messagesContainer.appendChild(msgDiv);
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }

            function showTypingIndicator() {
                if (document.getElementById('typingIndicator')) return;
                
                const indicator = document.createElement('div');
                indicator.className = 'typing-indicator';
                indicator.id = 'typingIndicator';
                indicator.innerHTML = `
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                `;
                messagesContainer.appendChild(indicator);
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }

            function removeTypingIndicator() {
                const indicator = document.getElementById('typingIndicator');
                if (indicator) {
                    indicator.remove();
                }
            }

            window.sendSuggestion = function(text) {
                inputEl.value = text;
                sendMessage();
            };
        });
    </script>
    @stack('scripts')
</body>

</html>