@extends('layouts.app')

@section('title', 'Login - CafeFinder')

@push('styles')
<style>
.auth-page {
    min-height: calc(100vh - 200px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem 0;
}

.auth-card {
    width: 100%;
    max-width: 440px;
    background: var(--white);
    border-radius: 28px;
    border: 1px solid var(--gray-100);
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
}

.auth-header {
    text-align: center;
    padding: 2.5rem 2.5rem 1.5rem;
}

.auth-icon {
    width: 72px;
    height: 72px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    box-shadow: 0 12px 28px rgba(74, 52, 42, 0.3);
}

.auth-icon i {
    font-size: 1.75rem;
    color: var(--white);
}

.auth-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 0.5rem;
}

.auth-subtitle {
    color: var(--gray-500);
    font-size: 0.9375rem;
}

.auth-body {
    padding: 1.5rem 2.5rem 2.5rem;
}

.auth-footer {
    text-align: center;
    padding: 1.5rem 2.5rem 2rem;
    border-top: 1px solid var(--gray-100);
    background: var(--gray-50);
}

.auth-link {
    color: var(--primary);
    font-weight: 600;
    transition: color 0.2s;
}

.auth-link:hover {
    color: var(--primary-light);
}
    @media (max-width: 480px) {
        .auth-page { padding: 1rem 0; align-items: flex-start; }
        .auth-card { border-radius: 0; box-shadow: none; border-left: none; border-right: none; }
        .auth-header { padding: 2.5rem 1.5rem 1rem; }
        .auth-body { padding: 1.5rem; }
        .auth-footer { padding: 1.5rem; }
    }
</style>
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-card fade-in">
        <div class="auth-header">
            <div class="auth-icon">
                <i class="fas fa-sign-in-alt"></i>
            </div>
            <h1 class="auth-title">Selamat Datang</h1>
            <p class="auth-subtitle">Masuk ke akun CafeFinder kamu</p>
        </div>

        <div class="auth-body">
            @if($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">
                    <i class="fas fa-arrow-right"></i>
                    Masuk
                </button>
            </form>
        </div>

        <div class="auth-footer">
            <p style="color: var(--gray-500);">
                Belum punya akun?
                <a href="{{ route('register') }}" class="auth-link">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection