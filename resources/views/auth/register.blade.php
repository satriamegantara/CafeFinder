@extends('layouts.app')

@section('title', 'Register - CafeFinder')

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

        .form-hint {
            font-size: 0.8125rem;
            color: var(--gray-400);
            margin-top: 0.5rem;
        }

        .password-strength {
            margin-top: 0.65rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.4rem 0.85rem;
        }

        .password-rule {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--gray-400);
            transition: color 0.2s;
        }

        .password-rule .rule-icon {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--gray-100);
            color: var(--gray-400);
            font-size: 0.7rem;
            transition: all 0.2s;
        }

        .password-rule.is-valid {
            color: #059669;
        }

        .password-rule.is-valid .rule-icon {
            background: #d1fae5;
            color: #047857;
        }

        .password-rule.is-invalid {
            color: #b91c1c;
        }

        .password-rule.is-invalid .rule-icon {
            background: #fee2e2;
            color: #b91c1c;
        }
    </style>
@endpush

@section('content')
    <div class="auth-page">
        <div class="auth-card fade-in">
            <div class="auth-header">
                <div class="auth-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h1 class="auth-title">Buat Akun</h1>
                <p class="auth-subtitle">Bergabung dengan komunitas CafeFinder</p>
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

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap" required autofocus
                            style="@error('name') border-color: var(--danger); @enderror">
                        @error('name')
                            <div style="color: var(--danger); font-size: 0.8125rem; margin-top: 0.375rem; font-weight: 500;">
                                {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                            placeholder="nama@email.com" required
                            style="@error('email') border-color: var(--danger); @enderror">
                        @error('email')
                            <div style="color: var(--danger); font-size: 0.8125rem; margin-top: 0.375rem; font-weight: 500;">
                                {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control"
                            placeholder="Min 8 karakter, huruf besar, kecil, angka, simbol" required minlength="8">
                        <p class="form-hint">Min. 8 karakter, harus ada huruf kapital, huruf kecil, angka, dan simbol
                            (@$!%*#?&^)</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="passwordConfirmInput" class="form-control"
                            placeholder="Masukkan ulang password" required autocomplete="new-password">
                        <p class="form-hint" id="confirmHint" style="display: none;"></p>
                    </div>

                    <button type="submit" id="submitBtn" class="btn btn-primary" style="width: 100%; padding: 1rem;">
                        <i class="fas fa-user-plus"></i>
                        Daftar
                    </button>
                </form>
            </div>

            <div class="auth-footer">
                <p style="color: var(--gray-500);">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="auth-link">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const passwordInput = document.getElementById('passwordInput');
            const passwordConfirmInput = document.getElementById('passwordConfirmInput');
            const rulesContainer = document.getElementById('passwordRules');
            const confirmHint = document.getElementById('confirmHint');
            const submitBtn = document.getElementById('submitBtn');
            const form = document.getElementById('registerForm');

            const rules = {
                length: (v) => v.length >= 8,
                uppercase: (v) => /[A-Z]/.test(v),
                lowercase: (v) => /[a-z]/.test(v),
                number: (v) => /[0-9]/.test(v),
                symbol: (v) => /[@$!%*#?&^]/.test(v),
            };

            function updateRule(el, valid) {
                el.classList.remove('is-valid', 'is-invalid');
                if (valid) {
                    el.classList.add('is-valid');
                } else {
                    el.classList.add('is-invalid');
                }
            }

            function validatePassword() {
                const value = passwordInput.value;
                let allValid = true;

                rulesContainer.querySelectorAll('.password-rule').forEach((el) => {
                    const rule = el.dataset.rule;
                    const value2 = value.length === 0 ? '' : value;
                    const isValid = rules[rule](value2);
                    updateRule(el, isValid);
                    if (!isValid) allValid = false;
                });

                // Konfirmasi password cocok?
                if (passwordConfirmInput.value.length > 0) {
                    checkConfirm();
                }

                return allValid && value.length > 0;
            }

            function checkConfirm() {
                const match = passwordInput.value === passwordConfirmInput.value && passwordInput.value.length > 0;
                confirmHint.style.display = match ? 'none' : 'block';
                if (!match) {
                    confirmHint.style.color = '#b91c1c';
                    confirmHint.innerHTML = '<i class="fas fa-exclamation-circle"></i> Konfirmasi password tidak cocok.';
                }
                return match;
            }

            passwordInput.addEventListener('input', validatePassword);
            passwordConfirmInput.addEventListener('input', checkConfirm);

            form.addEventListener('submit', function (e) {
                const passwordOk = validatePassword();
                const confirmOk = checkConfirm();
                if (!passwordOk || !confirmOk) {
                    e.preventDefault();
                    // Focus ke field yang pertama kali gagal
                    if (!passwordOk) {
                        passwordInput.focus();
                    } else {
                        passwordConfirmInput.focus();
                    }
                }
            });
        })();
    </script>
@endpush