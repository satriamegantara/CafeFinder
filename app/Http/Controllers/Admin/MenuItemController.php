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
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string|max:500',
            'price'        => 'required|integer|min:0',
            'category'     => 'required|in:Minuman,Makanan,Snack,Dessert',
            'is_available' => 'boolean',
            'images'       => 'nullable|array',
            'images.*'     => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['cafe_id']      = $cafe->id;
        $validated['is_available'] = $request->boolean('is_available', true);

        $menuItem = MenuItem::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $menuItem->images()->create([
                    'image_path' => $image->store('menu-items', 'public'),
                    'sort_order' => $index + 1,
                ]);
            }
        }

        return back()->with('menu_success', 'Menu berhasil ditambahkan!');
    }

    public function update(Request $request, Cafe $cafe, MenuItem $menuItem)
    {
        if ($menuItem->cafe_id !== $cafe->id) {
            abort(404, 'Menu tidak ditemukan pada kafe ini.');
        }

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string|max:500',
            'price'        => 'required|integer|min:0',
            'category'     => 'required|in:Minuman,Makanan,Snack,Dessert',
            'is_available' => 'boolean',
            'images'       => 'nullable|array',
            'images.*'     => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['is_available'] = $request->boolean('is_available', true);

        $menuItem->update($validated);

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
}
