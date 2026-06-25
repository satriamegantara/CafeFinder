<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\CafeGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CafeGalleryController extends Controller
{
    public function store(Request $request, Cafe $cafe)
    {
        $validated = $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'captions.*' => 'nullable|string|max:255',
        ]);

        $maxSort = $cafe->galleries()->max('sort_order') ?? 0;
        $uploaded = [];

        if (isset($validated['images'])) {
            foreach ($validated['images'] as $index => $file) {
                $path = $file->store('cafes/gallery', 'public');
                $captions = $validated['captions'][$index] ?? null;
                
                $gallery = CafeGallery::create([
                    'cafe_id' => $cafe->id,
                    'image' => $path,
                    'caption' => $captions,
                    'sort_order' => $maxSort + $index + 1,
                ]);
                $uploaded[] = $gallery;
            }
        }

        return redirect()->back()->with('gallery_success', count($uploaded) . ' foto berhasil ditambahkan ke galeri.');
    }

    public function updateOrder(Request $request, Cafe $cafe)
    {
        // Accept JSON body (Content-Type: application/json)
        $payload = json_decode($request->getContent(), true);
        $order = $payload['order'] ?? [];

        if (empty($order)) {
            return response()->json(['error' => 'Empty order'], 400);
        }

        \Log::info("[Gallery updateOrder] cafe={$cafe->id} order=" . json_encode($order));

        // Validate IDs exist and belong to this cafe
        $validIds = CafeGallery::where('cafe_id', $cafe->id)->pluck('id')->toArray();
        foreach ($order as $index => $galleryId) {
            if (!in_array((int)$galleryId, $validIds)) {
                \Log::warning("[Gallery updateOrder] Invalid ID {$galleryId}");
                continue;
            }
            CafeGallery::where('id', (int)$galleryId)->update(['sort_order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    public function destroy(Cafe $cafe, CafeGallery $gallery)
    {
        if ($gallery->cafe_id !== $cafe->id) {
            return redirect()->back()->with('error', 'Foto tidak ditemukan.');
        }

        Storage::disk('public')->delete($gallery->image);
        $gallery->delete();

        return redirect()->back()->with('gallery_success', 'Foto berhasil dihapus.');
    }

    public function moveUp(Cafe $cafe, CafeGallery $gallery)
    {
        $current = $gallery->sort_order;
        $prev = CafeGallery::where('cafe_id', $cafe->id)
            ->where('sort_order', '<', $current)
            ->orderByDesc('sort_order')
            ->first();

        if ($prev) {
            $prevSort = $prev->sort_order;
            $prev->update(['sort_order' => $current]);
            $gallery->update(['sort_order' => $prevSort]);
        }

        return redirect()->back();
    }

    public function moveDown(Cafe $cafe, CafeGallery $gallery)
    {
        $current = $gallery->sort_order;
        $next = CafeGallery::where('cafe_id', $cafe->id)
            ->where('sort_order', '>', $current)
            ->orderBy('sort_order')
            ->first();

        if ($next) {
            $nextSort = $next->sort_order;
            $next->update(['sort_order' => $current]);
            $gallery->update(['sort_order' => $nextSort]);
        }

        return redirect()->back();
    }
}
