@extends('layouts.admin')

@section('page-title', 'Edit Kafe: ' . $cafe->name)
@section('page-description', 'Perbarui data kafe')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.cafes.update', $cafe) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Nama Kafe *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $cafe->name) }}" required>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Alamat *</label>
                    <textarea name="address" class="form-control" rows="2" required>{{ old('address', $cafe->address) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Kota *</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city', $cafe->city) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $cafe->phone) }}">
                </div>

                <div class="form-group" style="grid-column: span 2; background: var(--gray-50); padding: 1.25rem; border-radius: 16px; border: 1px solid var(--gray-100); margin-bottom: 0.5rem;">
                    <label class="form-label" style="display: flex; justify-content: space-between;">
                        <span>Lokasi Geografis (Latitude & Longitude)</span>
                        <span style="font-size: 0.75rem; font-weight: 500; color: var(--primary);">Tips: Klik pada peta atau tempel link Google Maps</span>
                    </label>
                    
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                        <input type="url" name="google_maps_url" id="gmaps_url" class="form-control" value="{{ old('google_maps_url', $cafe->google_maps_url) }}" placeholder="Tempel link Google Maps di sini (Contoh: https://maps.app.goo.gl/...)" style="font-size: 0.85rem;">
                        <button type="button" class="btn btn-secondary" onclick="extractCoords()" style="white-space: nowrap; font-size: 0.85rem;">
                            <i class="fas fa-magic"></i> Ekstrak
                        </button>
                    </div>

                    <div id="admin-map" style="height: 250px; border-radius: 12px; border: 1px solid var(--gray-200); margin-bottom: 1rem; z-index: 1;"></div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label class="form-label" style="font-size: 0.75rem; color: var(--gray-500);">Latitude</label>
                            <input type="text" name="latitude" id="lat_field" class="form-control" value="{{ old('latitude', $cafe->latitude) }}" placeholder="-7.41xx" readonly>
                        </div>
                        <div>
                            <label class="form-label" style="font-size: 0.75rem; color: var(--gray-500);">Longitude</label>
                            <input type="text" name="longitude" id="lng_field" class="form-control" value="{{ old('longitude', $cafe->longitude) }}" placeholder="109.24xx" readonly>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Range Harga *</label>
                    <select name="price_range" class="form-control" required>
                        <option value="<Rp25.000" {{ old('price_range', $cafe->price_range) === '<Rp25.000' ? 'selected' : '' }}>&lt;Rp25.000</option>
                        <option value="Rp25.000-Rp50.000" {{ old('price_range', $cafe->price_range) === 'Rp25.000-Rp50.000' ? 'selected' : '' }}>Rp25.000-Rp50.000</option>
                        <option value="Rp50.000-Rp100.000" {{ old('price_range', $cafe->price_range) === 'Rp50.000-Rp100.000' ? 'selected' : '' }}>Rp50.000-Rp100.000</option>
                        <option value=">Rp100.000" {{ old('price_range', $cafe->price_range) === '>Rp100.000' ? 'selected' : '' }}>&gt;Rp100.000</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="active" {{ old('status', $cafe->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="pending" {{ old('status', $cafe->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="inactive" {{ old('status', $cafe->status) === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Jam Buka</label>
                    <input type="text" name="opening_hours" class="form-control" value="{{ old('opening_hours', $cafe->opening_hours) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">URL Gambar</label>
                    <input type="url" name="image" class="form-control" value="{{ old('image', $cafe->image) }}">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $cafe->description) }}</textarea>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Fasilitas</label>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.75rem;">
                        @foreach($facilities as $facility)
                        <label class="form-check">
                            <input type="checkbox" name="facilities[]" value="{{ $facility->id }}"
                                   {{ in_array($facility->id, $selectedFacilities) ? 'checked' : '' }}>
                            <span>{{ $facility->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-100);">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Perbarui
                </button>
                <a href="{{ route('admin.cafes.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

{{-- ─── Kelola Galeri Foto ─── --}}
<div class="card" style="margin-top: 2rem;">
    <div class="card-body">

        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.75rem;">
            <div>
                <h3 style="font-size: 1.1rem; font-weight: 800; color: var(--gray-800); margin-bottom: 0.2rem;">
                    <i class="fas fa-images" style="color: var(--primary); margin-right: 0.5rem; font-size: 0.95rem;"></i>Kelola Galeri Foto
                </h3>
                <p style="font-size: 0.8125rem; color: var(--gray-400); margin: 0;">{{ $cafe->galleries->count() }} foto tersedia</p>
            </div>
            <button onclick="document.getElementById('addGalleryForm').classList.toggle('hidden-form')"
                    class="btn btn-primary" style="font-size: 0.875rem; padding: 0.6rem 1.25rem; border-radius: 10px;">
                <i class="fas fa-plus" style="margin-right: 0.4rem;"></i>Tambah Foto
            </button>
        </div>

        @if(session('gallery_success'))
        <div class="alert alert-success" style="margin-bottom: 1.5rem;">
            <i class="fas fa-check-circle"></i> {{ session('gallery_success') }}
        </div>
        @endif

        <form action="{{ route('admin.gallery.store', $cafe) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="addGalleryForm" class="hidden-form" style="background: var(--gray-50); border-radius: 16px; padding: 1.5rem; margin-bottom: 1.75rem; border: 1px solid var(--gray-100);">
                <h4 style="font-size: 0.9rem; font-weight: 700; color: var(--gray-700); margin-bottom: 1.25rem; text-transform: uppercase; letter-spacing: 0.05em;">Upload Foto Baru</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; align-items: end;">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label" style="font-size: 0.8rem;">Pilih Foto * <span style="color: var(--gray-400);">(maks 5 foto, max 5MB per foto)</span></label>
                        <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label" style="font-size: 0.8rem;">Caption <span style="color: var(--gray-400);">(opsional)</span></label>
                        <input type="text" name="captions[]" class="form-control" placeholder="Deskripsi foto (opsional)">
                    </div>
                </div>
                <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary" style="font-size: 0.875rem; padding: 0.6rem 1.25rem; border-radius: 10px;">
                        <i class="fas fa-upload" style="margin-right: 0.3rem;"></i>Upload
                    </button>
                    <button type="button" class="btn btn-secondary" style="font-size: 0.875rem; padding: 0.6rem 1.25rem; border-radius: 10px;" onclick="document.getElementById('addGalleryForm').classList.add('hidden-form')">
                        Batal
                    </button>
                </div>
            </div>
        </form>

        @if($cafe->galleries->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem;">
            @foreach($cafe->galleries as $gallery)
            <div style="border-radius: 12px; overflow: hidden; border: 1px solid var(--gray-100); position: relative;">
                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->caption ?: $cafe->name }}" style="width: 100%; height: 140px; object-fit: cover;">
                @if($gallery->caption)
                <div style="padding: 0.4rem 0.6rem; font-size: 0.75rem; color: var(--gray-600); background: var(--gray-50); font-weight: 600;">{{ $gallery->caption }}</div>
                @endif
                <div style="padding: 0.4rem; display: flex; gap: 0.35rem; border-top: 1px solid var(--gray-100); background: var(--gray-50);">
                    <form action="{{ route('admin.gallery.up', [$cafe, $gallery]) }}" method="POST" style="flex: 1;">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="font-size: 0.7rem; padding: 0.3rem; border-radius: 6px; width: 100%;" title="Naikkan">
                            <i class="fas fa-arrow-up"></i>
                        </button>
                    </form>
                    <form action="{{ route('admin.gallery.down', [$cafe, $gallery]) }}" method="POST" style="flex: 1;">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="font-size: 0.7rem; padding: 0.3rem; border-radius: 6px; width: 100%;" title="Turunkan">
                            <i class="fas fa-arrow-down"></i>
                        </button>
                    </form>
                    <form action="{{ route('admin.gallery.destroy', [$cafe, $gallery]) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn" style="font-size: 0.7rem; padding: 0.3rem; border-radius: 6px; width: 100%; background: rgba(239,68,68,0.08); color: #DC2626; border: none;" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align: center; padding: 3rem 1rem; color: var(--gray-400);">
            <i class="fas fa-camera" style="font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.2;"></i>
            <p style="font-weight: 600; color: var(--gray-500);">Belum ada foto di galeri</p>
            <p style="font-size: 0.875rem;">Klik "Tambah Foto" untuk mengunggah foto ke galeri kafe ini.</p>
        </div>
        @endif

    </div>
</div>

{{-- ─── Kelola Menu ─── --}}
<div class="card" style="margin-top: 2rem;">
    <div class="card-body">

        {{-- Header --}}
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.75rem;">
            <div>
                <h3 style="font-size: 1.1rem; font-weight: 800; color: var(--gray-800); margin-bottom: 0.2rem;">
                    <i class="fas fa-utensils" style="color: var(--primary); margin-right: 0.5rem; font-size: 0.95rem;"></i>Kelola Menu
                </h3>
                <p style="font-size: 0.8125rem; color: var(--gray-400); margin: 0;">{{ $cafe->menuItems->count() }} item menu tersedia</p>
            </div>
            <button onclick="document.getElementById('addMenuForm').classList.toggle('hidden-form')"
                    class="btn btn-primary" style="font-size: 0.875rem; padding: 0.6rem 1.25rem; border-radius: 10px;">
                <i class="fas fa-plus" style="margin-right: 0.4rem;"></i>Tambah Menu
            </button>
        </div>

        @if(session('menu_success'))
        <div class="alert alert-success" style="margin-bottom: 1.5rem;">
            <i class="fas fa-check-circle"></i> {{ session('menu_success') }}
        </div>
        @endif

        {{-- Form Tambah Menu --}}
        <div id="addMenuForm" class="hidden-form" style="background: var(--gray-50); border-radius: 16px; padding: 1.5rem; margin-bottom: 1.75rem; border: 1px solid var(--gray-100);">
            <h4 style="font-size: 0.9rem; font-weight: 700; color: var(--gray-700); margin-bottom: 1.25rem; text-transform: uppercase; letter-spacing: 0.05em;">Item Baru</h4>
            <form action="{{ route('admin.menus.store', $cafe) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 1rem; align-items: end;">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label" style="font-size: 0.8rem;">Nama Menu *</label>
                        <input type="text" name="name" class="form-control" placeholder="cth: Kopi Susu Gula Aren" required>
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label" style="font-size: 0.8rem;">Kategori *</label>
                        <select name="category" class="form-control" required>
                            <option value="Minuman">Minuman</option>
                            <option value="Makanan">Makanan</option>
                            <option value="Snack">Snack</option>
                            <option value="Dessert">Dessert</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label" style="font-size: 0.8rem;">Harga (Rp) *</label>
                        <input type="number" name="price" class="form-control" placeholder="25000" min="0" required>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label class="form-check" style="margin: 0 0 0.5rem;">
                            <input type="checkbox" name="is_available" value="1" checked>
                            <span style="font-size: 0.8rem; font-weight: 600;">Tersedia</span>
                        </label>
                        <button type="submit" class="btn btn-primary" style="font-size: 0.875rem; padding: 0.6rem; border-radius: 10px; width: 100%;">
                            <i class="fas fa-save" style="margin-right: 0.3rem;"></i>Simpan
                        </button>
                    </div>
                </div>
                <div class="form-group" style="margin-top: 1rem; margin-bottom: 0;">
                    <label class="form-label" style="font-size: 0.8rem;">Deskripsi <span style="color: var(--gray-400); font-weight: 400;">(opsional)</span></label>
                    <input type="text" name="description" class="form-control" placeholder="Deskripsi singkat menu...">
                </div>
                <div class="form-group" style="margin-top: 1rem; margin-bottom: 0;">
                    <label class="form-label" style="font-size: 0.8rem;">Foto Menu <span style="color: var(--gray-400); font-weight: 400;">(bisa pilih lebih dari 1)</span></label>
                    <input type="file" name="images[]" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp" multiple style="padding: 0.5rem;">
                    <small style="color: var(--gray-400); font-size: 0.75rem;">Format: JPG, PNG, WEBP. Maks 2MB per foto.</small>
                </div>
            </form>
        </div>

        {{-- Tabel Daftar Menu --}}
        @if($cafe->menuItems->count() > 0)
        <div style="overflow-x: auto;">
            <table class="table" style="font-size: 0.875rem;">
                <thead>
                    <tr>
                        <th style="width: 35%;">Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cafe->menuItems as $item)
                    <tr id="menu-row-{{ $item->id }}">
                        <td>
                            <div style="font-weight: 700; color: var(--gray-800);">{{ $item->name }}</div>
                            @if($item->description)
                            <div style="font-size: 0.775rem; color: var(--gray-400); margin-top: 0.1rem;">{{ $item->description }}</div>
                            @endif
                            @if($item->images->count() > 0)
                            <div style="font-size: 0.75rem; color: var(--gray-400); margin-top: 0.25rem;">
                                <i class="fas fa-images"></i> {{ $item->images->count() }} foto
                            </div>
                            @endif
                        </td>
                        <td>
                            @php
                                $catColors = ['Minuman'=>'#3B82F6','Makanan'=>'#10B981','Snack'=>'#F59E0B','Dessert'=>'#EC4899'];
                            @endphp
                            <span style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.2rem 0.65rem; border-radius: 20px; font-size: 0.775rem; font-weight: 700; background: {{ $catColors[$item->category] ?? '#6B7280' }}18; color: {{ $catColors[$item->category] ?? '#6B7280' }};">
                                {{ $item->category }}
                            </span>
                        </td>
                        <td style="font-weight: 700; color: var(--gray-700);">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>
                            @if($item->is_available)
                                <span style="padding: 0.2rem 0.65rem; border-radius: 20px; font-size: 0.775rem; font-weight: 700; background: rgba(16,185,129,0.1); color: #059669;">● Tersedia</span>
                            @else
                                <span style="padding: 0.2rem 0.65rem; border-radius: 20px; font-size: 0.775rem; font-weight: 700; background: rgba(107,114,128,0.1); color: #6B7280;">● Habis</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                <button onclick="toggleEdit({{ $item->id }})" class="btn btn-secondary" style="font-size: 0.75rem; padding: 0.4rem 0.85rem; border-radius: 8px;">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.menus.destroy', [$cafe, $item]) }}" method="POST" style="display: inline;"
                                      onsubmit="return confirm('Hapus menu {{ $item->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn" style="font-size: 0.75rem; padding: 0.4rem 0.85rem; border-radius: 8px; background: rgba(239,68,68,0.08); color: #DC2626; border: 1px solid rgba(239,68,68,0.15);">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                            {{-- Inline edit form --}}
                            <div id="edit-form-{{ $item->id }}" style="display: none; margin-top: 1rem; text-align: left;">
                                <form action="{{ route('admin.menus.update', [$cafe, $item]) }}" method="POST" enctype="multipart/form-data">
                                    @csrf @method('PUT')
                                    <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 0.75rem; margin-bottom: 0.75rem;">
                                        <input type="text" name="name" class="form-control" value="{{ $item->name }}" placeholder="Nama" required style="font-size: 0.8rem;">
                                        <select name="category" class="form-control" style="font-size: 0.8rem;">
                                            @foreach(['Minuman','Makanan','Snack','Dessert'] as $cat)
                                            <option value="{{ $cat }}" {{ $item->category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                            @endforeach
                                        </select>
                                        <input type="number" name="price" class="form-control" value="{{ $item->price }}" placeholder="Harga" min="0" required style="font-size: 0.8rem;">
                                    </div>
                                    <div style="display: flex; gap: 0.75rem; align-items: center; margin-bottom: 0.75rem;">
                                        <input type="text" name="description" class="form-control" value="{{ $item->description }}" placeholder="Deskripsi..." style="font-size: 0.8rem; flex: 1;">
                                        <label class="form-check" style="white-space: nowrap;">
                                            <input type="checkbox" name="is_available" value="1" {{ $item->is_available ? 'checked' : '' }}>
                                            <span style="font-size: 0.8rem;">Tersedia</span>
                                        </label>
                                    </div>

                                    {{-- Existing photos --}}
                                    @if($item->images->count() > 0)
                                    <div style="margin-bottom: 0.75rem;">
                                        <label class="form-label" style="font-size: 0.8rem;">Foto Saat Ini</label>
                                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                            @foreach($item->images as $img)
                                            <div style="position: relative; width: 70px; height: 70px; border-radius: 8px; overflow: hidden; border: 1px solid var(--gray-100);">
                                                <img src="{{ $img->image_url }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                <form action="{{ route('admin.menus.images.destroy', [$item, $img]) }}" method="POST" style="position: absolute; top: 2px; right: 2px;" onsubmit="return confirm('Hapus foto ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" style="background: rgba(239,68,68,0.9); color: white; border: none; width: 20px; height: 20px; border-radius: 50%; cursor: pointer; font-size: 0.6rem; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif

                                    <div style="margin-bottom: 0.75rem;">
                                        <label class="form-label" style="font-size: 0.8rem;">Tambah Foto Baru <span style="color: var(--gray-400); font-weight: 400;">(opsional, bisa lebih dari 1)</span></label>
                                        <input type="file" name="images[]" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp" multiple style="padding: 0.4rem; font-size: 0.8rem;">
                                    </div>

                                    <button type="submit" class="btn btn-primary" style="font-size: 0.8rem; padding: 0.5rem 1rem; border-radius: 8px; white-space: nowrap;">
                                        <i class="fas fa-check"></i> Simpan
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div style="text-align: center; padding: 3rem 1rem; color: var(--gray-400);">
            <i class="fas fa-utensils" style="font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.2;"></i>
            <p style="font-weight: 600; color: var(--gray-500);">Belum ada menu</p>
            <p style="font-size: 0.875rem;">Klik "Tambah Menu" untuk menambahkan item pertama.</p>
        </div>
        @endif

    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .hidden-form { display: none !important; }
    .leaflet-container { cursor: crosshair; }
</style>
@endpush


@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Initialize map
    const initialLat = {{ $cafe->latitude ?? -7.4150 }};
    const initialLng = {{ $cafe->longitude ?? 109.2450 }};
    const map = L.map('admin-map').setView([initialLat, initialLng], 15);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let marker = L.marker([initialLat, initialLng]).addTo(map);

    function setLocation(lat, lng) {
        if (marker) map.removeLayer(marker);
        marker = L.marker([lat, lng]).addTo(map);
        map.setView([lat, lng], 16);
        document.getElementById('lat_field').value = lat.toFixed(8);
        document.getElementById('lng_field').value = lng.toFixed(8);
    }

    map.on('click', function(e) {
        setLocation(e.latlng.lat, e.latlng.lng);
    });

    function extractCoords() {
        const url = document.getElementById('gmaps_url').value;
        if (!url) return;

        // Regex for coordinates in URL
        const regex = /@(-?\d+\.\d+),(-?\d+\.\d+)/;
        const match = url.match(regex);

        if (match) {
            setLocation(parseFloat(match[1]), parseFloat(match[2]));
        } else {
            alert('Gagal mendeteksi koordinat. Pastikan link Google Maps benar (link panjang lebih disarankan).');
        }
    }

    function toggleEdit(id) {
        const form = document.getElementById('edit-form-' + id);
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
</script>
@endpush

@endsection