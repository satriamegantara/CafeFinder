<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Cafe;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CafeController extends Controller
{
    public function index(Request $request)
    {
        $query = Cafe::withTrashed();

        // Filter berdasarkan pencarian (grouped agar tidak konflik dengan filter lain)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('address', 'like', '%' . $search . '%')
                    ->orWhere('city', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan deleted status
        if ($request->filled('trashed') && $request->trashed === 'only') {
            $query->onlyTrashed();
        }

        $cafes = $query->latest()->paginate(10)->withQueryString();

        return view('admin.cafes.index', compact('cafes'));
    }

    public function create()
    {
        $facilities = Facility::all();
        return view('admin.cafes.create', compact('facilities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'maps_url' => 'nullable|url',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:5000',
            'price_range' => ['required', \Illuminate\Validation\Rule::in(['<Rp25.000', 'Rp25.000-Rp50.000', 'Rp50.000-Rp100.000', '>Rp100.000'])],
            'opening_hours' => 'nullable|string|max:100',
            'image_file' => 'nullable|image',
            'status' => 'required|in:active,inactive',
            'facilities' => 'nullable|array',
            'facilities.*' => 'integer|exists:facilities,id',
        ], [
            'name.required' => 'Nama kafe wajib diisi.',
            'address.required' => 'Alamat kafe wajib diisi.',
            'city.required' => 'Kota kafe wajib diisi.',
            'price_range.required' => 'Rentang harga wajib dipilih.',
            'price_range.in' => 'Pilihan rentang harga tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'image.url' => 'URL gambar tidak valid.',
            'maps_url.url' => 'Format link Google Maps tidak valid.',
            'facilities.*.exists' => 'Fasilitas yang dipilih tidak valid.',
        ]);

        $validated['status'] = $validated['status'] ?? 'active';

        if ($request->hasFile('image_file')) {
            $validated['image'] = $request->file('image_file')->store('cafes', 'public');
        }

        $cafe = Cafe::create($validated);

        if (isset($validated['facilities'])) {
            $cafe->facilities()->attach($validated['facilities']);
        }

        ActivityLog::record(
            'create_cafe',
            auth()->id(),
            Cafe::class,
            $cafe->id,
            ['name' => $cafe->name]
        );

        return redirect()->route('admin.cafes.index')->with('success', 'Kafe berhasil ditambahkan!');
    }

    public function show(Cafe $cafe)
    {
        $cafe->load(['facilities', 'reviews.user', 'reviews.images']);
        return view('admin.cafes.show', compact('cafe'));
    }

    public function edit(Cafe $cafe)
    {
        $facilities = Facility::all();
        $selectedFacilities = $cafe->facilities->pluck('id')->toArray();
        $cafe->load(['facilities', 'galleries']);
        return view('admin.cafes.edit', compact('cafe', 'facilities', 'selectedFacilities'));
    }

    public function update(Request $request, Cafe $cafe)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'maps_url' => 'nullable|url',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:5000',
            'price_range' => ['required', \Illuminate\Validation\Rule::in(['<Rp25.000', 'Rp25.000-Rp50.000', 'Rp50.000-Rp100.000', '>Rp100.000'])],
            'opening_hours' => 'nullable|string|max:100',
            'image_file' => 'nullable|image',
            'status' => 'required|in:active,inactive',
            'facilities' => 'nullable|array',
            'facilities.*' => 'integer|exists:facilities,id',
        ], [
            'name.required' => 'Nama kafe wajib diisi.',
            'address.required' => 'Alamat kafe wajib diisi.',
            'city.required' => 'Kota kafe wajib diisi.',
            'price_range.required' => 'Rentang harga wajib dipilih.',
            'price_range.in' => 'Pilihan rentang harga tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'image_file.image' => 'File yang diupload harus berupa gambar.',
            'maps_url.url' => 'Format link Google Maps tidak valid.',
        ]);

        if ($request->hasFile('image_file')) {
            if ($cafe->image && !str_starts_with($cafe->image, 'http')) {
                Storage::disk('public')->delete($cafe->image);
            }
            $validated['image'] = $request->file('image_file')->store('cafes', 'public');
        }

        $cafe->update($validated);

        $facilityIds = $request->input('facilities', []);
        $cafe->facilities()->sync($facilityIds);

        ActivityLog::record(
            'edit_cafe',
            auth()->id(),
            Cafe::class,
            $cafe->id,
            ['name' => $cafe->name]
        );

        return redirect()->route('admin.cafes.index')->with('success', 'Kafe berhasil diperbarui!');
    }

    public function destroy(Cafe $cafe)
    {
        ActivityLog::record(
            'delete_cafe',
            auth()->id(),
            Cafe::class,
            $cafe->id,
            ['name' => $cafe->name]
        );

        $cafe->delete();
        return redirect()->route('admin.cafes.index')->with('success', 'Kafe berhasil dihapus!');
    }

    /**
     * Restore cafe yang telah di-soft-delete
     */
    public function restore($id)
    {
        $cafe = Cafe::withTrashed()->findOrFail($id);

        if (!$cafe->trashed()) {
            return redirect()->route('admin.cafes.index')->with('error', 'Kafe ini tidak dihapus.');
        }

        $cafe->restore();

        ActivityLog::record(
            'restore_cafe',
            auth()->id(),
            Cafe::class,
            $cafe->id,
            ['name' => $cafe->name]
        );

        return redirect()->route('admin.cafes.index')->with('success', 'Kafe berhasil dipulihkan!');
    }

    /**
     * Force delete cafe yang sudah di-soft-delete
     */
    public function forceDelete($id)
    {
        $cafe = Cafe::withTrashed()->findOrFail($id);

        if (!$cafe->trashed()) {
            return redirect()->route('admin.cafes.index')->with('error', 'Kafe ini tidak dihapus.');
        }

        ActivityLog::record(
            'force_delete_cafe',
            auth()->id(),
            Cafe::class,
            $cafe->id,
            ['name' => $cafe->name]
        );

        // Detach semua relasi sebelum force delete
        $cafe->facilities()->detach();
        $cafe->galleries()->each(function ($g) {
            if (!empty($g->image) && Storage::disk('public')->exists($g->image)) {
                Storage::disk('public')->delete($g->image);
            }
            $g->delete();
        });
        $cafe->menuItems()->each(function ($menuItem) {
            foreach ($menuItem->images as $image) {
                if (!empty($image->image_path) && Storage::disk('public')->exists($image->image_path)) {
                    Storage::disk('public')->delete($image->image_path);
                }
                $image->delete();
            }
            $menuItem->delete();
        });
        $cafe->reviews()->each(fn($r) => $r->delete());

        $cafe->forceDelete();
        return redirect()->route('admin.cafes.trashed')->with('success', 'Kafe berhasil dihapus permanen!');
    }
}