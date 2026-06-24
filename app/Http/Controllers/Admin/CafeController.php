<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Cafe;
use App\Models\Facility;
use Illuminate\Http\Request;

class CafeController extends Controller
{
    public function index(Request $request)
    {
        $query = Cafe::withTrashed();

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('address', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan deleted status
        if ($request->filled('trashed')) {
            if ($request->trashed === 'only') {
                $query->onlyTrashed();
            } else {
                $query->withoutTrashed();
            }
        }

        $cafes = $query->latest()->paginate(10);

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
            'latitude' => 'nullable|numeric|min:-90|max:90',
            'longitude' => 'nullable|numeric|min:-180|max:180',
            'google_maps_url' => 'nullable|url|max:500',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:5000',
            'price_range' => ['required', \Illuminate\Validation\Rule::in(['<Rp25.000', 'Rp25.000-Rp50.000', 'Rp50.000-Rp100.000', '>Rp100.000'])],
            'opening_hours' => 'nullable|string|max:100',
            'image' => 'nullable|url',
            'status' => 'required|in:active,pending,inactive',
        ], [
            'name.required' => 'Nama kafe wajib diisi.',
            'address.required' => 'Alamat kafe wajib diisi.',
            'city.required' => 'Kota kafe wajib diisi.',
            'price_range.required' => 'Rentang harga wajib dipilih.',
            'price_range.in' => 'Pilihan rentang harga tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'image.url' => 'URL gambar tidak valid.',
        ]);

        $validated['status'] = $validated['status'] ?? 'pending';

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
        $cafe->load(['facilities', 'reviews.user']);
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
            'latitude' => 'nullable|numeric|min:-90|max:90',
            'longitude' => 'nullable|numeric|min:-180|max:180',
            'google_maps_url' => 'nullable|url|max:500',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:5000',
            'price_range' => ['required', \Illuminate\Validation\Rule::in(['<Rp25.000', 'Rp25.000-Rp50.000', 'Rp50.000-Rp100.000', '>Rp100.000'])],
            'opening_hours' => 'nullable|string|max:100',
            'image' => 'nullable|url',
            'status' => 'required|in:active,pending,inactive',
            'facilities' => 'array',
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
        ]);

        $cafe->update($validated);

        if (isset($validated['facilities'])) {
            $cafe->facilities()->sync($validated['facilities']);
        } else {
            $cafe->facilities()->detach();
        }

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
    public function restore(Cafe $cafe)
    {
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
    public function forceDelete(Cafe $cafe)
    {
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

        $cafe->forceDelete();
        return redirect()->route('admin.cafes.trashed')->with('success', 'Kafe berhasil dihapus permanen!');
    }
}