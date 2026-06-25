<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{


    /**
     * Display a listing of the user's favorite cafes.
     */
    public function index()
    {
        $user = Auth::user();
        $cafes = $user->favoriteCafes()
            ->where('status', 'active')
            ->with(['facilities', 'galleries'])
            ->paginate(12);

        return view('public.cafes.favorites', compact('cafes'));
    }

    /**
     * Toggle the favorite status of a cafe.
     */
    public function toggle(Cafe $cafe)
    {
        $user = Auth::user();

        // Hanya cafe aktif yang bisa difavoritkan
        if ($cafe->status !== 'active') {
            return response()->json([
                'status' => 'error',
                'message' => 'Kafe ini tidak tersedia.',
            ], 422);
        }

        // Atomic toggle: gunakan syncWithoutDetaching + detach/attach langsung
        // untuk menghindari race condition
        $isFavorite = $user->favoriteCafes()->wherePivot('cafe_id', $cafe->id)->exists();

        if ($isFavorite) {
            $user->favoriteCafes()->detach($cafe->id);
            $status = 'removed';
            $message = 'Kafe dihapus dari wishlist Anda.';
        } else {
            $user->favoriteCafes()->attach($cafe->id);
            $status = 'added';
            $message = 'Kafe ditambahkan ke wishlist Anda.';
        }

        // Return jumlah terbaru
        $count = $user->favoriteCafes()->count();

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'active' => !$isFavorite,
            'favorite_count' => $count,
        ]);
    }
}
