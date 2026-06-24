<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $cafeId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
        ], [
            'rating.required' => 'Rating wajib diisi.',
            'rating.integer' => 'Rating harus berupa angka.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'comment.max' => 'Komentar tidak boleh lebih dari 1000 karakter.',
        ]);

        $cafe = $cafeId instanceof Cafe ? $cafeId : Cafe::findOrFail($cafeId);
        $cafeIdValue = $cafe->id;

        if ($cafe->status !== 'active') {
            return back()->withErrors(['error' => 'Kafe ini tidak dapat di-review.']);
        }

        $existingReview = Review::where('cafe_id', $cafeIdValue)
            ->where('user_id', auth()->id())
            ->exists();

        if ($existingReview) {
            return back()->withErrors(['error' => 'Anda sudah memberikan review untuk kafe ini.']);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reviews', 'public');
        }

        try {
            Review::create([
                'cafe_id' => $cafeIdValue,
                'user_id' => auth()->id(),
                'rating' => $request->rating,
                'comment' => $request->comment,
                'image' => $imagePath,
                'status' => 'approved',
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000' || str_contains($e->getMessage(), 'UNIQUE') || str_contains($e->getMessage(), 'Duplicate')) {
                return back()->withErrors(['error' => 'Anda sudah memberikan review untuk kafe ini.']);
            }
            throw $e;
        }

        $cafe->calculateRating();

        return back()->with('success', 'Review berhasil ditambahkan!');
    }
}
