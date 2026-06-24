@extends('layouts.admin')

@section('page-title', 'Tambah Kafe Baru')
@section('page-description', 'Tambahkan data kafe baru')

@section('content')
<div class="card">
    <div class="card-body">
        @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 1.5rem; border-radius: 12px; background: #fef2f2; border: 1px solid #fee2e2; color: #991b1b; padding: 1rem;">
            <p style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan:</p>
            <ul style="margin: 0; padding-left: 1.5rem; font-size: 0.875rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.cafes.store') }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                <div class="form-group">
                    <label class="form-label">Status Kafe *</label>
                    <select name="status" class="form-control" required>
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Nama Kafe *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama kafe" required>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Alamat *</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Masukkan alamat lengkap" required>{{ old('address') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Kota *</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="Contoh: Jakarta" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="021-xxxxxxx">
                </div>

                <div class="form-group" style="grid-column: span 2; background: var(--gray-50); padding: 1.25rem; border-radius: 16px; border: 1px solid var(--gray-100); margin-bottom: 0.5rem;">
                    <label class="form-label" style="display: flex; justify-content: space-between;">
                        <span>Lokasi Geografis (Latitude & Longitude)</span>
                        <span style="font-size: 0.75rem; font-weight: 500; color: var(--primary);">Tips: Klik pada peta atau tempel link Google Maps</span>
                    </label>
                    
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                        <input type="url" name="google_maps_url" id="gmaps_url" class="form-control" value="{{ old('google_maps_url') }}" placeholder="Tempel link Google Maps di sini (Contoh: https://maps.app.goo.gl/...)" style="font-size: 0.85rem;">
                        <button type="button" class="btn btn-secondary" onclick="extractCoords()" style="white-space: nowrap; font-size: 0.85rem;">
                            <i class="fas fa-magic"></i> Ekstrak
                        </button>
                    </div>

                    <div id="admin-map" style="height: 250px; border-radius: 12px; border: 1px solid var(--gray-200); margin-bottom: 1rem; z-index: 1;"></div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label class="form-label" style="font-size: 0.75rem; color: var(--gray-500);">Latitude</label>
                            <input type="text" name="latitude" id="lat_field" class="form-control" value="{{ old('latitude') }}" placeholder="-7.41xx" readonly>
                        </div>
                        <div>
                            <label class="form-label" style="font-size: 0.75rem; color: var(--gray-500);">Longitude</label>
                            <input type="text" name="longitude" id="lng_field" class="form-control" value="{{ old('longitude') }}" placeholder="109.24xx" readonly>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Range Harga *</label>
                    <select name="price_range" class="form-control" required>
                        <option value="<Rp25.000" {{ old('price_range') === '<Rp25.000' ? 'selected' : '' }}>&lt;Rp25.000</option>
                        <option value="Rp25.000-Rp50.000" {{ old('price_range') === 'Rp25.000-Rp50.000' ? 'selected' : '' }}>Rp25.000-Rp50.000</option>
                        <option value="Rp50.000-Rp100.000" {{ old('price_range') === 'Rp50.000-Rp100.000' ? 'selected' : '' }}>Rp50.000-Rp100.000</option>
                        <option value=">Rp100.000" {{ old('price_range') === '>Rp100.000' ? 'selected' : '' }}>&gt;Rp100.000</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="active" {{ old('status', 'pending') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="inactive" {{ old('status', 'pending') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Jam Buka</label>
                    <input type="text" name="opening_hours" class="form-control" value="{{ old('opening_hours') }}" placeholder="08:00 - 22:00">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">URL Gambar</label>
                    <input type="url" name="image" class="form-control" value="{{ old('image') }}" placeholder="https://contoh.com/gambar.jpg">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Jelaskan tentang kafe ini...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Fasilitas</label>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.75rem;">
                        @foreach($facilities as $facility)
                        <label class="form-check">
                            <input type="checkbox" name="facilities[]" value="{{ $facility->id }}"
                                   {{ is_array(old('facilities')) && in_array($facility->id, old('facilities')) ? 'checked' : '' }}>
                            <span>{{ $facility->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-100);">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Simpan
                </button>
                <a href="{{ route('admin.cafes.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .leaflet-container { cursor: crosshair; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Initialize map
    const defaultCenter = [-7.4150, 109.2450]; // Purwokerto
    const map = L.map('admin-map').setView(defaultCenter, 13);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let marker;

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

        // Regex for coordinates in URL (e.g., ...@ -7.4253173,109.23126,17z...)
        const regex = /@(-?\d+\.\d+),(-?\d+\.\d+)/;
        const match = url.match(regex);

        if (match) {
            setLocation(parseFloat(match[1]), parseFloat(match[2]));
        } else {
            alert('Gagal mendeteksi koordinat. Pastikan link Google Maps benar (link panjang lebih disarankan).');
        }
    }
</script>
@endpush
@endsection