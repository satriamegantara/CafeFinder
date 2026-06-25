<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Rate limiting: max 4 percobaan gagal (percobaan ke-5 diblokir) selama 5 menit
        $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 4)) {
            return back()->withErrors([
                'email' => 'Akun terkunci sementara selama 5 menit',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            $user = Auth::user();
            ActivityLog::record(
                'login',
                $user->id,
                User::class,
                $user->id
            );

            if ($user->isAdmin()) {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended('/');
        }

        RateLimiter::hit($throttleKey, 300); // blokir selama 5 menit (300 detik)

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Rate limiting: max 3 percobaan registrasi per menit per IP
        $throttleKey = 'register|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'email' => "Terlalu banyak percobaan registrasi. Silakan coba lagi dalam {$seconds} detik.",
            ])->onlyInput('name', 'email');
        }

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email:rfc|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'confirmed',
                'regex:/[A-Z]/',      // min 1 huruf kapital
                'regex:/[a-z]/',      // min 1 huruf kecil
                'regex:/[0-9]/',      // min 1 angka
                'regex:/[@$!%*#?&^]/',// min 1 simbol
            ],
        ], [
            'password.min' => 'Password minimal 8 karakter, harus ada huruf kapital, huruf kecil, angka, dan simbol!',
            'password.regex' => 'Password minimal 8 karakter, harus ada huruf kapital, huruf kecil, angka, dan simbol!',
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 255 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.regex' => 'Password harus mengandung huruf kapital, huruf kecil, angka, dan simbol (@$!%*#?&^).',
        ]);

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'member',
            ]);

            // Auto-login setelah registrasi berhasil
            Auth::login($user);
            $request->session()->regenerate();

            // Catat activity log
            ActivityLog::record(
                'register',
                $user->id,
                User::class,
                $user->id
            );

            // Bersihkan rate limiter setelah berhasil
            RateLimiter::clear($throttleKey);
        } catch (\Exception $e) {
            // Jika gagal, reset rate limiter agar user bisa coba lagi
            RateLimiter::clear($throttleKey);
            throw $e;
        }

        return redirect()->intended('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}