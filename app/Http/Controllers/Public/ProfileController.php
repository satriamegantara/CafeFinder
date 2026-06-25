<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    /**
     * Menampilkan profil pengguna dan riwayat review.
     */
    public function index()
    {
        $user = Auth::user();

        // Mengambil riwayat review milik user saat ini beserta data cafenya
        $reviews = $user->reviews()->with('cafe')->latest()->get();

        // Menghitung statistik ulasan user
        $totalReviews = $reviews->count();
        $averageRating = $totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0;

        return view('public.profile.index', compact('user', 'reviews', 'totalReviews', 'averageRating'));
    }

    /**
     * Memperbarui biodata profil dan foto profil (avatar).
     */
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Force the email parameter to be the user's current email since the input is disabled
        $request->merge(['email' => $user->email]);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'preferences' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'], // max 10MB
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'bio.max' => 'Bio tidak boleh lebih dari 1000 karakter.',
            'avatar.mimes' => 'Format gambar harus jpeg, png, jpg, gif, atau webp.',
            'avatar.max' => 'Ukuran gambar tidak boleh lebih dari 10MB.',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->bio = $request->bio;
        $user->preferences = $request->preferences;

        // Proses hapus foto profil (avatar) jika diminta
        if ($request->input('delete_avatar') == '1') {
            if ($user->avatar && File::exists(public_path($user->avatar))) {
                File::delete(public_path($user->avatar));
            }
            $user->avatar = null;
        }

        // Proses unggah foto profil (avatar)
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');

            // Validasi MIME type asli untuk mencegah upload file berbahaya
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($file->getMimeType(), $allowedMimes, true)) {
                return back()->withErrors(['avatar' => 'Tipe MIME file tidak diizinkan.']);
            }

            $extension = $file->getClientOriginalExtension();
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $extension;
            $destinationPath = public_path('uploads/avatars');

            // Memastikan direktori penyimpanan ada
            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }

            // Hapus avatar lama jika ada di server lokal
            if ($user->avatar && File::exists(public_path($user->avatar))) {
                File::delete(public_path($user->avatar));
            }

            // Pindahkan file ke folder tujuan
            $file->move($destinationPath, $filename);

            // Simpan path relatif ke database
            $user->avatar = 'uploads/avatars/' . $filename;
        }

        $user->save();

        // Rekam aktivitas
        ActivityLog::record(
            'update_profile',
            $user->id,
            User::class,
            $user->id,
            ['name' => $user->name, 'email' => $user->email]
        );

        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }

    /**
     * Memperbarui password pengguna.
     */
    public function updatePassword(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'confirmed',
                'different:current_password',
                'regex:/[A-Z]/',      // min 1 huruf kapital
                'regex:/[a-z]/',      // min 1 huruf kecil
                'regex:/[0-9]/',      // min 1 angka
                'regex:/[@$!%*#?&^]/',// min 1 simbol
            ],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.max' => 'Password baru maksimal 255 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
            'password.regex' => 'Password baru harus mengandung huruf kapital, huruf kecil, angka, dan simbol (@$!%*#?&^).',
        ]);

        // Simpan password baru
        $user->password = Hash::make($request->password);
        $user->save();

        // Invalidate semua session lain (tetap login di device ini)
        auth()->guard()->logoutOtherDevices($request->current_password);

        // Rekam aktivitas
        ActivityLog::record(
            'change_password',
            $user->id,
            User::class,
            $user->id
        );

        // Logout pengguna dan hancurkan session agar diarahkan login ulang (sesuai TC-050)
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Password Anda berhasil diperbarui! Silakan masuk kembali dengan password baru Anda.');
    }
}
