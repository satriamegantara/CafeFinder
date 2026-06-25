<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\MenuItem;
use App\Models\MenuItemImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    public function store(Request $request, Cafe $cafe)
    {
        $validated = $request->validate([
            'images'   => 'required|array|min:1',
            'images.*' => 'image',
        ]);

        $maxSort = $cafe->menuItems()->max('sort_order') ?? 0;
        $count = $cafe->menuItems()->count();

        foreach ($request->file('images') as $i => $image) {
            $count++;
            $maxSort++;
            $menuItem = MenuItem::create([
                'cafe_id'      => $cafe->id,
                'name'         => 'Menu #' . $count,
                'description'  => null,
                'price'        => 0,
                'category'     => 'Minuman',
                'is_available' => true,
                'sort_order'   => $maxSort,
            ]);

            $menuItem->images()->create([
                'image_path' => $image->store('menu-items', 'public'),
                'sort_order' => 1,
            ]);
        }

        return back()->with('menu_success', 'Foto menu berhasil ditambahkan!');
    }

    public function update(Request $request, Cafe $cafe, MenuItem $menuItem)
    {
        if ($menuItem->cafe_id !== $cafe->id) {
            abort(404, 'Menu tidak ditemukan pada kafe ini.');
        }

        $validated = $request->validate([
            'name'          => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'nullable|integer|min:0',
            'category'      => 'nullable|in:Minuman,Makanan,Snack,Dessert',
            'is_available'  => 'nullable|boolean',
            'images'        => 'nullable|array',
            'images.*'      => 'image',
        ]);

        if (isset($validated['name'])) $menuItem->name = $validated['name'];
        if (isset($validated['description'])) $menuItem->description = $validated['description'];
        if (isset($validated['price'])) $menuItem->price = $validated['price'];
        if (isset($validated['category'])) $menuItem->category = $validated['category'];
        if (isset($validated['is_available'])) $menuItem->is_available = (bool) $validated['is_available'];
        $menuItem->save();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $menuItem->images()->create([
                    'image_path' => $image->store('menu-items', 'public'),
                    'sort_order' => $menuItem->images()->count() + 1,
                ]);
            }
        }

        return back()->with('menu_success', 'Menu berhasil diperbarui!');
    }

    public function destroyImage(MenuItem $menuItem, MenuItemImage $image)
    {
        // Validasi: image harus milik menuItem
        if ($image->menu_item_id !== $menuItem->id) {
            abort(404, 'Foto tidak ditemukan pada menu ini.');
        }

        if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }
        $image->delete();
        return back()->with('menu_success', 'Foto berhasil dihapus!');
    }

    public function destroy(Cafe $cafe, MenuItem $menuItem)
    {
        // Pastikan menu item ini milik cafe yang sedang diedit
        if ($menuItem->cafe_id !== $cafe->id) {
            abort(404, 'Menu tidak ditemukan pada kafe ini.');
        }

        foreach ($menuItem->images as $image) {
            if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
        }
        $menuItem->delete();
        return back()->with('menu_success', 'Menu berhasil dihapus!');
    }

    public function reorder(Request $request, Cafe $cafe)
    {
        $payload = json_decode($request->getContent(), true);
        $order = $payload['order'] ?? [];

        if (empty($order)) {
            return response()->json(['error' => 'Empty order'], 400);
        }

        \Log::info("[Menu reorder] cafe={$cafe->id} order=" . json_encode($order));

        foreach ($order as $index => $menuId) {
            MenuItem::where('id', (int)$menuId)->where('cafe_id', $cafe->id)->update(['sort_order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    public function reorderImages(Request $request, Cafe $cafe, MenuItem $menuItem)
    {
        if ($menuItem->cafe_id !== $cafe->id) {
            abort(404, 'Menu tidak ditemukan pada kafe ini.');
        }

        $payload = json_decode($request->getContent(), true);
        $order = $payload['order'] ?? [];

        if (empty($order)) {
            return response()->json(['error' => 'Empty order'], 400);
        }

        \Log::info("[MenuImages reorder] cafe={$cafe->id} menu={$menuItem->id} order=" . json_encode($order));

        foreach ($order as $index => $imageId) {
            MenuItemImage::where('id', (int)$imageId)->where('menu_item_id', $menuItem->id)->update(['sort_order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }
}
