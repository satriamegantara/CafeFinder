@extends('layouts.admin')

@section('page-title', 'Tambah Kafe Baru')
@section('page-description', 'Tambahkan data kafe baru')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.cafes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="resp-form-grid">
                <div class="form-group resp-col-span-2">
                    <label class="form-label">Nama Kafe *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama kafe" required>
                </div>

                <div class="form-group resp-col-span-2">
                    <label class="form-label">Alamat *</label>
                    <textarea name="address" class="form-control" rows="2" style="resize: vertical; min-height: 52px;" placeholder="Masukkan alamat lengkap" required>{{ old('address') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Kota *</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="Contoh: Jakarta" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="021-xxxxxxx" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9+\-\s]/g,'')" autocomplete="tel">
                </div>

                <div class="form-group resp-col-span-2">
                    <label class="form-label">Link Google Maps</label>
                    <input type="url" name="maps_url" class="form-control" value="{{ old('maps_url') }}" placeholder="https://maps.app.goo.gl/... atau https://www.google.com/maps/place/...">
                    <p style="font-size: 0.75rem; color: var(--gray-500); margin-top: 0.5rem;">
                        <i class="fas fa-info-circle"></i>
                        Buka Google Maps → cari lokasi kafe → klik <b>Bagikan</b> → salin link, lalu tempel di sini.
                    </p>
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
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', 'active') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Jam Operasional</label>

                    <label class="form-check" style="margin-bottom: 0.75rem;">
                        <input type="checkbox" name="is_24_hours" id="is_24_hours" value="1"
                               {{ old('is_24_hours') ? 'checked' : '' }}
                               onchange="toggle24Hours(this.checked)">
                        <span>Buka 24 Jam</span>
                    </label>

                    <div id="timeInputs">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group" style="margin: 0;">
                                <label class="form-label" style="font-size: 0.8rem;">Jam Buka</label>
                                <input type="time" name="opening_time" id="opening_time" class="form-control"
                                       value="{{ old('opening_time') }}">
                            </div>
                            <div class="form-group" style="margin: 0;">
                                <label class="form-label" style="font-size: 0.8rem;">Jam Tutup</label>
                                <input type="time" name="closing_time" id="closing_time" class="form-control"
                                       value="{{ old('closing_time') }}">
                            </div>
                        </div>
                        <p id="timeError" style="color: #dc2626; font-size: 0.8rem; margin-top: 0.5rem; display: none;">
                            Jam tutup harus lebih besar dari jam buka.
                        </p>
                    </div>
                </div>

                <script>
                    function toggle24Hours(checked) {
                        const timeInputs = document.getElementById('timeInputs');
                        const openingTime = document.getElementById('opening_time');
                        const closingTime = document.getElementById('closing_time');
                        if (checked) {
                            timeInputs.style.opacity = '0.5';
                            timeInputs.style.pointerEvents = 'none';
                            openingTime.value = '';
                            closingTime.value = '';
                        } else {
                            timeInputs.style.opacity = '1';
                            timeInputs.style.pointerEvents = 'auto';
                        }
                    }
                </script>

                <div class="form-group resp-col-span-2">
                    <label class="form-label">
                        Gambar Kafe
                        <span style="font-weight: 500; color: var(--gray-400); font-size: 0.8125rem;">(bisa upload lebih dari satu, susun urutan dengan drag)</span>
                    </label>
                    <div class="cafe-images-uploader" id="cafeImagesUploader">
                        <input type="file" name="cafe_images[]" id="cafeImagesInput"
                               class="cafe-images-input"
                               accept="image/jpeg,image/png,image/jpg,image/webp"
                               multiple>
                        <label for="cafeImagesInput" class="cafe-images-trigger">
                            <div class="cafe-images-icon">
                                <i class="fas fa-cloud-arrow-up"></i>
                            </div>
                            <div class="cafe-images-text">
                                <strong>Klik untuk upload gambar kafe</strong>
                                <span>Format: JPG, PNG, WEBP. Gambar pertama akan jadi foto utama.</span>
                            </div>
                        </label>
                        <div class="cafe-images-preview sortable" id="cafeImagesPreview"></div>
                    </div>
                    <p style="font-size: 0.75rem; color: var(--gray-500); margin-top: 0.6rem;">
                        <i class="fas fa-info-circle"></i>
                        Geser (drag) thumbnail untuk mengubah urutan. Urutan tersimpan saat Anda klik <b>Simpan</b>.
                    </p>
                </div>

                <div class="form-group resp-col-span-2">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" style="resize: vertical; min-height: 52px;" placeholder="Jelaskan tentang kafe ini...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group resp-col-span-2">
                    <label class="form-label">
                        Fasilitas
                        <span style="font-weight: 500; color: var(--gray-400); font-size: 0.8125rem;">(pilih satu atau lebih)</span>
                    </label>
                    <div class="facility-pills-grid">
                        @foreach($facilities as $facility)
                        <label class="facility-pill-card">
                            <input type="checkbox" name="facilities[]" value="{{ $facility->id }}"
                                   {{ is_array(old('facilities')) && in_array($facility->id, old('facilities')) ? 'checked' : '' }}>
                            <div class="facility-pill-inner">
                                <div class="facility-pill-icon">
                                    <i class="fas fa-{{ $facility->icon ?? 'check' }}"></i>
                                </div>
                                <div class="facility-pill-name">{{ $facility->name }}</div>
                                <div class="facility-pill-check">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Menu Images (opsional, akan dibuat otomatis menjadi "Menu #N") --}}
                <div class="form-group resp-col-span-2">
                    <label class="form-label">
                        Foto Menu
                        <span style="font-weight: 500; color: var(--gray-400); font-size: 0.8125rem;">(opsional, bisa pilih lebih dari satu)</span>
                    </label>
                    <div class="menu-images-uploader" id="menuImagesUploader">
                        <input type="file" name="menu_images[]" id="menuImagesInput"
                               class="menu-images-input"
                               accept="image/jpeg,image/png,image/jpg,image/webp"
                               multiple>
                        <label for="menuImagesInput" class="menu-images-trigger">
                            <div class="menu-images-icon">
                                <i class="fas fa-cloud-arrow-up"></i>
                            </div>
                            <div class="menu-images-text">
                                <strong>Klik untuk upload foto menu</strong>
                                <span>Format: JPG, PNG, WEBP. Bisa pilih lebih dari satu.</span>
                            </div>
                        </label>
                        <div class="menu-images-preview" id="menuImagesPreview"></div>
                    </div>
                    <p style="font-size: 0.75rem; color: var(--gray-500); margin-top: 0.6rem;">
                        <i class="fas fa-info-circle"></i>
                        Setiap foto akan otomatis dibuatkan entri menu terpisah. Anda bisa mengubah nama, harga, dan kategori menu di halaman <b>Edit Kafe</b> setelah kafe tersimpan.
                    </p>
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

    /* Modern Facility Pills */
    .facility-pills-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 0.5rem;
    }

    .facility-pill-card {
        cursor: pointer;
        position: relative;
        display: block;
        flex: 0 0 auto;
        max-width: 220px;
    }

    .facility-pill-card {
        cursor: pointer;
        position: relative;
        display: block;
    }

    .facility-pill-card input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
        width: 0;
        height: 0;
    }

    .facility-pill-inner {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.85rem 1rem;
        background: var(--white);
        border: 1.5px solid var(--gray-200);
        border-radius: 14px;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .facility-pill-inner::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        opacity: 0;
        transition: opacity 0.25s ease;
        z-index: 0;
    }

    .facility-pill-icon,
    .facility-pill-name,
    .facility-pill-check {
        position: relative;
        z-index: 1;
        transition: color 0.25s ease;
    }

    .facility-pill-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(74, 52, 42, 0.06);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        flex-shrink: 0;
        transition: all 0.25s ease;
    }

    .facility-pill-name {
        flex: 1;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--coffee-dark);
        line-height: 1.3;
    }

    .facility-pill-check {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: transparent;
        border: 1.5px solid var(--gray-200);
        color: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.65rem;
        flex-shrink: 0;
        transition: all 0.25s ease;
    }

    .facility-pill-check i {
        opacity: 0;
        transform: scale(0.5);
        transition: all 0.25s ease;
    }

    .facility-pill-card:hover .facility-pill-inner {
        border-color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(74, 52, 42, 0.08);
    }

    .facility-pill-card:hover .facility-pill-icon {
        background: var(--primary);
        color: var(--white);
    }

    .facility-pill-card input[type="checkbox"]:checked ~ .facility-pill-inner {
        border-color: var(--primary);
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        box-shadow: 0 8px 22px rgba(74, 52, 42, 0.22);
    }

    .facility-pill-card input[type="checkbox"]:checked ~ .facility-pill-inner::before {
        opacity: 1;
    }

    .facility-pill-card input[type="checkbox"]:checked ~ .facility-pill-inner .facility-pill-icon,
    .facility-pill-card input[type="checkbox"]:checked ~ .facility-pill-inner .facility-pill-name {
        color: var(--white);
    }

    .facility-pill-card input[type="checkbox"]:checked ~ .facility-pill-inner .facility-pill-icon {
        background: rgba(255, 255, 255, 0.18);
    }

    .facility-pill-card input[type="checkbox"]:checked ~ .facility-pill-inner .facility-pill-check {
        background: var(--white);
        border-color: var(--white);
        color: var(--primary);
    }

    .facility-pill-card input[type="checkbox"]:checked ~ .facility-pill-inner .facility-pill-check i {
        opacity: 1;
        transform: scale(1);
    }

    .facility-pill-card input[type="checkbox"]:focus-visible ~ .facility-pill-inner {
        outline: 2px solid var(--primary);
        outline-offset: 2px;
    }

    @media (max-width: 640px) {
        .facility-pills-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }
    }

    /* Cafe Images Uploader (multi-image + sortable) */
    .cafe-images-uploader {
        position: relative;
    }

    .cafe-images-input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }

    .cafe-images-trigger {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        background: var(--gray-50);
        border: 2px dashed var(--gray-200);
        border-radius: 16px;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .cafe-images-trigger:hover {
        background: var(--gray-100);
        border-color: var(--primary);
    }

    .cafe-images-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: var(--white);
        border: 1.5px solid var(--gray-200);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
        transition: all 0.25s ease;
    }

    .cafe-images-trigger:hover .cafe-images-icon {
        background: var(--primary);
        color: var(--white);
        border-color: var(--primary);
    }

    .cafe-images-text {
        flex: 1;
    }

    .cafe-images-text strong {
        display: block;
        font-size: 0.9rem;
        color: var(--coffee-dark);
        margin-bottom: 0.15rem;
    }

    .cafe-images-text span {
        font-size: 0.8rem;
        color: var(--gray-500);
    }

    .cafe-images-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 0.85rem;
        margin-top: 1rem;
    }

    .cafe-img-thumb {
        position: relative;
        width: 130px;
        height: 130px;
        border-radius: 12px;
        overflow: hidden;
        border: 1.5px solid var(--gray-200);
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        cursor: grab;
        background: var(--gray-50);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        animation: cafeThumbIn 0.3s ease;
        user-select: none;
        -webkit-user-drag: element;
    }

    @keyframes cafeThumbIn {
        from { opacity: 0; transform: scale(0.8); }
        to { opacity: 1; transform: scale(1); }
    }

    .cafe-img-thumb:hover {
        border-color: var(--primary);
        box-shadow: 0 6px 16px rgba(74, 52, 42, 0.12);
    }

    .cafe-img-thumb.is-primary {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(74, 52, 42, 0.15), 0 6px 16px rgba(74, 52, 42, 0.18);
    }

    .cafe-img-thumb.is-dragging {
        opacity: 0.5;
        cursor: grabbing;
        transform: scale(0.95);
    }

    .cafe-img-thumb.drag-over {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(74, 52, 42, 0.25);
    }

    .cafe-img-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        pointer-events: none;
    }

    .cafe-img-thumb .primary-badge {
        position: absolute;
        top: 6px;
        left: 6px;
        background: var(--primary);
        color: var(--white);
        font-size: 0.65rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 999px;
        letter-spacing: 0.03em;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    .cafe-img-thumb .drag-handle {
        position: absolute;
        top: 6px;
        right: 36px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: rgba(255,255,255,0.92);
        color: var(--coffee-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }

    .cafe-img-thumb .remove-thumb {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: rgba(220, 38, 38, 0.92);
        color: white;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        transition: all 0.2s ease;
    }

    .cafe-img-thumb .remove-thumb:hover {
        background: rgb(220, 38, 38);
        transform: scale(1.1);
    }

    .cafe-images-count {
        font-size: 0.8rem;
        color: var(--gray-500);
        margin-top: 0.5rem;
        width: 100%;
    }

    @media (max-width: 640px) {
        .cafe-images-trigger {
            padding: 1rem;
        }
        .cafe-images-icon {
            width: 40px;
            height: 40px;
            font-size: 1.1rem;
        }
        .cafe-img-thumb {
            width: 100px;
            height: 100px;
        }
    }

    /* Menu Images Uploader */
    .menu-images-uploader {
        position: relative;
    }

    .menu-images-input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }

    .menu-images-trigger {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        background: var(--gray-50);
        border: 2px dashed var(--gray-200);
        border-radius: 16px;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .menu-images-trigger:hover {
        background: var(--gray-100);
        border-color: var(--primary);
    }

    .menu-images-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: var(--white);
        border: 1.5px solid var(--gray-200);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
        transition: all 0.25s ease;
    }

    .menu-images-trigger:hover .menu-images-icon {
        background: var(--primary);
        color: var(--white);
        border-color: var(--primary);
    }

    .menu-images-text {
        flex: 1;
    }

    .menu-images-text strong {
        display: block;
        font-size: 0.9rem;
        color: var(--coffee-dark);
        margin-bottom: 0.15rem;
    }

    .menu-images-text span {
        font-size: 0.8rem;
        color: var(--gray-500);
    }

    .menu-images-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1rem;
    }

    .menu-img-thumb {
        position: relative;
        width: 100px;
        height: 100px;
        border-radius: 12px;
        overflow: hidden;
        border: 1.5px solid var(--gray-200);
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        animation: menuThumbIn 0.3s ease;
    }

    @keyframes menuThumbIn {
        from { opacity: 0; transform: scale(0.8); }
        to { opacity: 1; transform: scale(1); }
    }

    .menu-img-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .menu-img-thumb .remove-thumb {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: rgba(220, 38, 38, 0.9);
        color: white;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.6rem;
        transition: all 0.2s ease;
    }

    .menu-img-thumb .remove-thumb:hover {
        background: rgb(220, 38, 38);
        transform: scale(1.1);
    }

    .menu-images-count {
        font-size: 0.8rem;
        color: var(--gray-500);
        margin-top: 0.5rem;
    }

    @media (max-width: 640px) {
        .menu-images-trigger {
            padding: 1rem;
        }
        .menu-images-icon {
            width: 40px;
            height: 40px;
            font-size: 1.1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapEl = document.getElementById('admin-map');
    const gmapsUrlEl = document.getElementById('gmaps_url');
    const latField = document.getElementById('lat_field');
    const lngField = document.getElementById('lng_field');

    // Hanya inisialisasi map jika container tersedia (untuk menghindari JS error)
    if (mapEl && typeof L !== 'undefined') {
        const defaultCenter = [-7.4150, 109.2450]; // Purwokerto
        const map = L.map('admin-map').setView(defaultCenter, 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        let marker;

        window.setLocation = function(lat, lng) {
            if (marker) map.removeLayer(marker);
            marker = L.marker([lat, lng]).addTo(map);
            map.setView([lat, lng], 16);
            if (latField) latField.value = lat.toFixed(8);
            if (lngField) lngField.value = lng.toFixed(8);
        };

        map.on('click', function(e) {
            window.setLocation(e.latlng.lat, e.latlng.lng);
        });

        if (gmapsUrlEl) {
            window.extractCoords = function() {
                const url = gmapsUrlEl.value;
                if (!url) return;

                // Regex for coordinates in URL (e.g., ...@ -7.4253173,109.23126,17z...)
                const regex = /@(-?\d+\.\d+),(-?\d+\.\d+)/;
                const match = url.match(regex);

                if (match) {
                    window.setLocation(parseFloat(match[1]), parseFloat(match[2]));
                } else {
                    alert('Gagal mendeteksi koordinat. Pastikan link Google Maps benar (link panjang lebih disarankan).');
                }
            };
        }
    }
});

// ── Cafe Images Uploader (multi + sortable) ──
(function() {
    const input = document.getElementById('cafeImagesInput');
    const preview = document.getElementById('cafeImagesPreview');
    let files = [];
    let draggedIdx = null;

    if (!input || !preview) return;

    input.addEventListener('change', function() {
        const newFiles = Array.from(input.files);
        files = [...files, ...newFiles];
        renderPreviews();
    });

    function renderPreviews() {
        preview.innerHTML = '';

        if (files.length > 0) {
            files.forEach((file, idx) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'cafe-img-thumb' + (idx === 0 ? ' is-primary' : '');
                    div.draggable = true;
                    div.dataset.index = idx;

                    div.innerHTML = `
                        ${idx === 0 ? '<span class="primary-badge" draggable="false">Utama</span>' : ''}
                        <span class="drag-handle" draggable="false" aria-hidden="true"><i class="fas fa-grip-vertical"></i></span>
                        <img draggable="false" src="${e.target.result}" alt="Preview ${idx + 1}">
                        <button type="button" class="remove-thumb" draggable="false" data-idx="${idx}" title="Hapus">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    preview.appendChild(div);
                    attachDnD(div);
                };
                reader.readAsDataURL(file);
            });

            // ── Counter ──
            let countEl = document.getElementById('cafeImagesCount');
            if (!countEl) {
                countEl = document.createElement('p');
                countEl.id = 'cafeImagesCount';
                countEl.className = 'cafe-images-count';
                preview.after(countEl);
            }
            countEl.innerHTML = `<i class="fas fa-image"></i> ${files.length} foto${files.length > 1 ? ' (foto pertama jadi utama)' : ' (utama)'}`;

            if (files.length >= 10) {
                preview.nextElementSibling?.classList.add('hidden');
            }
        }

        // Remove handler
        preview.querySelectorAll('.remove-thumb').forEach(btn => {
            btn.addEventListener('click', function() {
                const removeIdx = parseInt(this.dataset.idx);
                files.splice(removeIdx, 1);
                renderPreviews();
            });
        });
    }

    function attachDnD(el) {
        el.addEventListener('dragstart', function(e) {
            draggedIdx = parseInt(this.dataset.index);
            this.classList.add('is-dragging');
            try {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', String(draggedIdx));
                // Prevent browser from trying to drag the image itself
                const img = this.querySelector('img');
                if (img) e.dataTransfer.setDragImage(img, 0, 0);
            } catch (_) {}
        });

        el.addEventListener('dragend', function() {
            this.classList.remove('is-dragging');
            preview.querySelectorAll('.cafe-img-thumb').forEach(t => t.classList.remove('drag-over'));
            draggedIdx = null;
        });

        el.addEventListener('dragover', function(e) {
            e.preventDefault();
            if (e.dataTransfer) e.dataTransfer.dropEffect = 'move';
            if (draggedIdx === null) return;
            const targetIdx = parseInt(this.dataset.index);
            if (targetIdx !== draggedIdx) {
                this.classList.add('drag-over');
            }
        });

        el.addEventListener('dragleave', function() {
            this.classList.remove('drag-over');
        });

        el.addEventListener('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            this.classList.remove('drag-over');
            if (draggedIdx === null) return;

            const targetIdx = parseInt(this.dataset.index);
            if (targetIdx === draggedIdx) return;

            // Reorder files array
            const movedFile = files.splice(draggedIdx, 1)[0];
            files.splice(targetIdx, 0, movedFile);
            renderPreviews();
        });
    }

    // ── Before submit: write the (possibly reordered) files back to input ──
    const form = input.closest('form');
    if (form) {
        form.addEventListener('submit', function() {
            const dt = new DataTransfer();
            files.forEach(f => dt.items.add(f));
            input.files = dt.files;
        });
    }
})();

// ── Menu Images Preview ──
(function() {
    const input = document.getElementById('menuImagesInput');
    const preview = document.getElementById('menuImagesPreview');
    let files = [];

    if (!input || !preview) return;

    input.addEventListener('change', function() {
        const newFiles = Array.from(input.files);
        files = [...files, ...newFiles];
        renderPreviews();
    });

    function renderPreviews() {
        preview.innerHTML = '';

        if (files.length > 0) {
            files.forEach((file, idx) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'menu-img-thumb';
                    div.innerHTML = `
                        <img src="${e.target.result}" alt="Preview ${idx + 1}">
                        <button type="button" class="remove-thumb" data-idx="${idx}" title="Hapus">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });

            // ── Counter ──
            let countEl = document.getElementById('menuImagesCount');
            if (!countEl) {
                countEl = document.createElement('p');
                countEl.id = 'menuImagesCount';
                countEl.className = 'menu-images-count';
                preview.after(countEl);
            }
            countEl.innerHTML = `<i class="fas fa-image"></i> ${files.length} foto siap diupload`;

            // ── Hide trigger if too many ──
            if (files.length >= 8) {
                preview.nextElementSibling?.classList.add('hidden');
            }
        }

        // Remove handler
        preview.querySelectorAll('.remove-thumb').forEach(btn => {
            btn.addEventListener('click', function() {
                const removeIdx = parseInt(this.dataset.idx);
                files.splice(removeIdx, 1);
                renderPreviews();
            });
        });
    }
})();
</script>
@endpush
@endsection