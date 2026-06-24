<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\Review;
use App\Models\ReviewImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function store(Request $request, $cafeId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:10240',
        ], [
            'rating.required' => 'Rating wajib diisi.',
            'rating.integer' => 'Rating harus berupa angka.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'comment.max' => 'Komentar tidak boleh lebih dari 1000 karakter.',
            'images.max' => 'Maksimal 5 foto yang dapat diunggah.',
            'images.*.image' => 'File harus berupa gambar.',
            'images.*.mimes' => 'Format foto harus jpeg, png, atau jpg.',
            'images.*.max' => 'Ukuran foto tidak boleh lebih dari 10MB.',
        ]);

        $cafe = $cafeId instanceof Cafe ? $cafeId : Cafe::findOrFail($cafeId);
        $cafeIdValue = $cafe->id;

        if ($cafe->status !== 'active') {
            return back()->withErrors(['error' => 'Kafe ini tidak dapat di-review.']);
        }

        $existingReview = Review::where('cafe_id', $cafeIdValue)
            ->where('user_id', auth()->id())
            ->first();

        DB::beginTransaction();
        try {
            if ($existingReview) {
                $existingReview->update([
                    'rating' => $request->rating,
                    'comment' => $request->comment,
                    'status' => 'approved',
                ]);
                $review = $existingReview;
                $message = 'Review berhasil diperbarui!';
            } else {
                $review = Review::create([
                    'cafe_id' => $cafeIdValue,
                    'user_id' => auth()->id(),
                    'rating' => $request->rating,
                    'comment' => $request->comment,
                    'status' => 'approved',
                ]);
                $message = 'Review berhasil ditambahkan!';
            }

            // Handle multiple images
            if ($request->hasFile('images')) {
                // Hapus gambar lama (file + records) jika ada
                $this->deleteReviewImages($review);

                // Hapus record gambar lama jika tidak ada file baru yang dikirim
                if (count($request->file('images')) === 0) {
                    $review->images()->delete();
                }

                $order = 0;
                foreach ($request->file('images') as $image) {
                    $path = $image->store('reviews', 'public');
                    ReviewImage::create([
                        'review_id' => $review->id,
                        'image_path' => $path,
                        'order' => $order++,
                    ]);
                }
            } elseif ($existingReview) {
                // Edit mode tapi tidak ada file baru diupload -> hapus foto lama
                $this->deleteReviewImages($review);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $cafe->calculateRating();

        return back()->with('success', $message);
    }

    private function deleteReviewImages(Review $review): void
    {
        foreach ($review->images as $img) {
            if (Storage::disk('public')->exists($img->image_path)) {
                Storage::disk('public')->delete($img->image_path);
            }
            $img->delete();
        }
    }
}
