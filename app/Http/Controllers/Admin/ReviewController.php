<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['cafe', 'user']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('cafe_id') && $request->cafe_id) {
            $query->where('cafe_id', $request->cafe_id);
        }

        $reviews = $query->with('images')->latest()->paginate(15);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function show(Review $review)
    {
        $review->load(['cafe', 'user', 'images']);
        return view('admin.reviews.show', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        $oldStatus = $review->status;
        $review->update($validated);

        // Hanya hitung ulang rating jika status berubah
        if ($oldStatus !== $validated['status']) {
            $review->cafe?->calculateRating();
        }

        return redirect()->back()->with('success', 'Status review berhasil diperbarui!');
    }

    public function destroy(Review $review)
    {
        $cafeId = $review->cafe_id;

        // Load cafe sebelum delete
        $cafe = $review->cafe;

        $review->delete();

        // Hitung ulang rating cafe setelah review dihapus
        if ($cafe) {
            $cafe->calculateRating();
        }

        return redirect()->route('admin.reviews.index')->with('success', 'Review berhasil dihapus!');
    }
}