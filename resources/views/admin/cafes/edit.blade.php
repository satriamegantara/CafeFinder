@extends('layouts.admin')

@section('page-title', 'Edit Kafe: ' . $cafe->name)
@section('page-description', 'Perbarui data kafe')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.cafes.update', $cafe) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; justify-content: flex-end;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Perbarui
                </button>
                <a href="{{ route('admin.cafes.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Batal
                </a>
            </div>

            <div class="resp-form-grid">
                <div class="form-group resp-col-span-2">
                    <label class="form-label">Nama Kafe *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $cafe->name) }}" required>
                </div>

                <div class="form-group resp-col-span-2">
                    <label class="form-label">Alamat *</label>
                    <textarea name="address" class="form-control" rows="2" style="resize: vertical;" required>{{ old('address', $cafe->address) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Kota *</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city', $cafe->city) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="tel" name="phone" class="form-control" value="{{ old('phone', $cafe->phone) }}" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9+\-\s]/g,'')" autocomplete="tel">
                </div>

                <div class="form-group resp-col-span-2">
                    <label class="form-label">Link Google Maps</label>
                    <input type="url" name="maps_url" class="form-control" value="{{ old('maps_url', $cafe->maps_url) }}" placeholder="https://maps.app.goo.gl/... atau https://www.google.com/maps/place/...">
                    <p style="font-size: 0.75rem; color: var(--gray-500); margin-top: 0.5rem;">
                        <i class="fas fa-info-circle"></i>
                        Buka Google Maps → cari lokasi kafe → klik <b>Bagikan</b> → salin link, lalu tempel di sini.
                    </p>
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
                        <option value="inactive" {{ old('status', $cafe->status) === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Jam Operasional</label>

                    <label class="form-check" style="margin-bottom: 0.75rem;">
                        <input type="checkbox" name="is_24_hours" id="is_24_hours" value="1"
                               {{ old('is_24_hours', $cafe->is_24_hours) ? 'checked' : '' }}
                               onchange="toggle24Hours(this.checked)">
                        <span>Buka 24 Jam</span>
                    </label>

                    <div id="timeInputs">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group" style="margin: 0;">
                                <label class="form-label" style="font-size: 0.8rem;">Jam Buka</label>
                                <input type="time" name="opening_time" id="opening_time" class="form-control"
                                       value="{{ old('opening_time', $cafe->opening_time ? substr($cafe->opening_time, 0, 5) : '') }}">
                            </div>
                            <div class="form-group" style="margin: 0;">
                                <label class="form-label" style="font-size: 0.8rem;">Jam Tutup</label>
                                <input type="time" name="closing_time" id="closing_time" class="form-control"
                                       value="{{ old('closing_time', $cafe->closing_time ? substr($cafe->closing_time, 0, 5) : '') }}">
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

                    // Initialize on page load
                    document.addEventListener('DOMContentLoaded', function() {
                        const checkbox = document.getElementById('is_24_hours');
                        if (checkbox && checkbox.checked) {
                            toggle24Hours(true);
                        }
                    });
                </script>

                <div class="form-group resp-col-span-2">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $cafe->description) }}</textarea>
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
                                   {{ in_array($facility->id, old('facilities', $selectedFacilities)) ? 'checked' : '' }}>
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
        <p style="font-size: 0.8125rem; color: var(--gray-500); margin-bottom: 1rem;">
            <i class="fas fa-info-circle"></i>
            Geser (drag) thumbnail untuk mengubah urutan. Foto pertama akan jadi foto utama di halaman detail kafe.
        </p>
        <div class="gallery-sortable" id="gallerySortable" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem;">
            @foreach($cafe->galleries as $gallery)
            <div class="gallery-sortable-item {{ $loop->first ? 'is-primary' : '' }}"
                 data-id="{{ $gallery->id }}"
                 draggable="true"
                 style="border-radius: 12px; overflow: hidden; border: 1.5px solid {{ $loop->first ? 'var(--primary)' : 'var(--gray-100)' }}; position: relative; cursor: grab; background: var(--white); transition: all 0.2s ease; user-select: none;">
                @if($loop->first)
                <span class="gallery-primary-badge">Utama</span>
                @endif
                <span class="gallery-drag-handle" title="Geser untuk atur urutan"><i class="fas fa-grip-vertical"></i></span>
                <img draggable="false" src="{{ $gallery->image_url }}" alt="{{ $gallery->caption ?: $cafe->name }}" style="width: 100%; height: 140px; object-fit: cover; pointer-events: none;">
                @if($gallery->caption)
                <div style="padding: 0.4rem 0.6rem; font-size: 0.75rem; color: var(--gray-600); background: var(--gray-50); font-weight: 600;">{{ $gallery->caption }}</div>
                @endif
                <div style="padding: 0.4rem; display: flex; gap: 0.35rem; border-top: 1px solid var(--gray-100); background: var(--gray-50);">
                    <form draggable="false" action="{{ route('admin.gallery.destroy', [$cafe, $gallery]) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn" draggable="false" style="font-size: 0.7rem; padding: 0.3rem; border-radius: 6px; width: 100%; background: rgba(239,68,68,0.08); color: #DC2626; border: none;" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        <div id="galleryOrderStatus" style="margin-top: 1rem; font-size: 0.8125rem; color: var(--gray-500); display: none;">
            <i class="fas fa-spinner fa-spin"></i> Menyimpan urutan...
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
        <div class="menu-section-header">
            <div>
                <h3 class="menu-section-title">
                    <span class="menu-section-icon"><i class="fas fa-utensils"></i></span>
                    Kelola Menu
                </h3>
                <p class="menu-section-subtitle">{{ $cafe->menuItems->count() }} item menu tersedia</p>
            </div>
            <button onclick="document.getElementById('addMenuForm').classList.toggle('hidden-form')"
                    class="btn btn-primary menu-add-btn">
                <i class="fas fa-plus"></i>
                <span>Tambah Menu</span>
            </button>
        </div>

        @if(session('menu_success'))
        <div class="alert alert-success" style="margin-bottom: 1.5rem;">
            <i class="fas fa-check-circle"></i> {{ session('menu_success') }}
        </div>
        @endif

        {{-- Form Tambah Menu (Dropzone Modern) --}}
        <div id="addMenuForm" class="hidden-form menu-upload-panel">
            <div class="menu-upload-head">
                <i class="fas fa-cloud-arrow-up"></i>
                <h4>Upload Foto Menu</h4>
            </div>
            <form action="{{ route('admin.menus.store', $cafe) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="menu-images-uploader" id="menuImagesUploader">
                    <input type="file" name="images[]" id="menuImagesInput"
                           class="menu-images-input"
                           accept="image/jpeg,image/png,image/jpg,image/webp"
                           multiple required>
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
                <div class="menu-upload-actions">
                    <button type="button" onclick="document.getElementById('addMenuForm').classList.add('hidden-form')"
                            class="menu-btn-cancel">
                        <i class="fas fa-xmark"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary menu-btn-upload">
                        <i class="fas fa-upload"></i> Upload Foto
                    </button>
                </div>
            </form>
        </div>

        {{-- Daftar Menu --}}
        @if($cafe->menuItems->count() > 0)
        <div class="menu-tip-bar">
            <i class="fas fa-circle-info"></i>
            <span>Geser (drag) untuk mengatur urutan menu. Di dalam setiap menu, geser thumbnail foto untuk atur urutan foto.</span>
        </div>
        <div id="menuItemsSortable" class="menu-items-grid">
            @foreach($cafe->menuItems as $item)
            <div class="menu-item-card {{ $loop->first ? 'is-primary' : '' }}"
                 data-id="{{ $item->id }}"
                 draggable="true">
                <div class="menu-item-bar">
                    <div class="menu-drag-handle" title="Geser untuk atur urutan">
                        <i class="fas fa-grip-vertical"></i>
                    </div>
                    <div class="menu-item-counter">
                        <span class="menu-counter-num">{{ $loop->iteration }}</span>
                    </div>
                </div>
                <div class="menu-item-body">
                    @if($item->images->count() > 0)
                    <div class="menu-images-sortable"
                         data-menu-id="{{ $item->id }}">
                        @foreach($item->images as $img)
                        <div class="menu-image-item"
                             data-id="{{ $img->id }}"
                             draggable="true">
                            <div class="menu-image-thumb">
                                <img draggable="false" src="{{ $img->image_url }}" alt="{{ $item->name }}">
                            </div>
                            <button type="button" class="menu-image-remove"
                                    data-menu-id="{{ $item->id }}"
                                    data-image-id="{{ $img->id }}"
                                    title="Hapus foto">
                                <i class="fas fa-trash-can"></i>
                                <span>Hapus</span>
                            </button>
                        </div>
                        @endforeach
                    </div>
                    <p class="menu-photo-tip"><i class="fas fa-circle-info"></i> Geser foto untuk atur urutan</p>
                    @else
                    <div class="menu-empty-photos">
                        <i class="fas fa-image"></i>
                        <span>Belum ada foto</span>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <div id="menuOrderStatus" class="menu-order-status">
            <i class="fas fa-spinner fa-spin"></i> <span>Menyimpan urutan menu...</span>
        </div>
        @else
        <div class="menu-empty-state">
            <div class="menu-empty-illustration">
                <i class="fas fa-utensils"></i>
            </div>
            <h4>Belum ada menu</h4>
            <p>Tambahkan item menu pertama untuk mulai mengelola daftar menu kafe ini.</p>
            <button onclick="document.getElementById('addMenuForm').classList.remove('hidden-form')"
                    class="btn btn-primary menu-add-btn">
                <i class="fas fa-plus"></i> <span>Tambah Menu Pertama</span>
            </button>
        </div>
        @endif

    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .hidden-form { display: none !important; }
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

    .gallery-sortable-item {
        user-select: none;
    }

    .gallery-sortable-item:hover {
        box-shadow: 0 6px 18px rgba(74, 52, 42, 0.1);
        transform: translateY(-2px);
    }

    .gallery-sortable-item.is-primary {
        box-shadow: 0 0 0 3px rgba(74, 52, 42, 0.15), 0 6px 18px rgba(74, 52, 42, 0.18);
    }

    .gallery-sortable-item.is-dragging {
        opacity: 0.5;
        cursor: grabbing;
        transform: scale(0.95);
    }

    .gallery-sortable-item.drag-over {
        border-color: var(--primary) !important;
        box-shadow: 0 0 0 3px rgba(74, 52, 42, 0.25);
    }

    .gallery-drag-handle {
        position: absolute;
        top: 8px;
        right: 40px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.94);
        color: var(--coffee-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        z-index: 2;
    }

    .gallery-primary-badge {
        position: absolute;
        top: 8px;
        left: 8px;
        background: var(--primary);
        color: var(--white);
        font-size: 0.65rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 999px;
        letter-spacing: 0.03em;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        z-index: 2;
    }

    /* ──────────────────────────────────────────────
       MENU MANAGEMENT (Modern)
       ────────────────────────────────────────────── */

    /* Section Header */
    .menu-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.75rem;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .menu-section-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--gray-800);
        margin: 0 0 0.3rem 0;
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }

    .menu-section-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: var(--white);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        box-shadow: 0 4px 10px rgba(74, 52, 42, 0.18);
    }

    .menu-section-subtitle {
        font-size: 0.8125rem;
        color: var(--gray-400);
        margin: 0;
        font-weight: 500;
    }

    .menu-add-btn {
        font-size: 0.875rem;
        padding: 0.65rem 1.25rem;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(74, 52, 42, 0.18);
        transition: all 0.25s ease;
    }

    .menu-add-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(74, 52, 42, 0.28);
    }

    /* Upload Panel */
    .menu-upload-panel {
        background: linear-gradient(135deg, var(--gray-50) 0%, #fafaf7 100%);
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.75rem;
        border: 1.5px dashed var(--gray-200);
    }

    .menu-upload-head {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        margin-bottom: 1.25rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--gray-100);
    }

    .menu-upload-head i {
        font-size: 1.1rem;
        color: var(--primary);
    }

    .menu-upload-head h4 {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--gray-700);
        margin: 0;
        letter-spacing: 0.01em;
    }

    .menu-upload-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.6rem;
        margin-top: 1rem;
    }

    .menu-btn-cancel {
        background: var(--white);
        border: 1.5px solid var(--gray-200);
        color: var(--gray-600);
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.6rem 1.1rem;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .menu-btn-cancel:hover {
        background: var(--gray-50);
        border-color: var(--gray-300);
        color: var(--gray-800);
    }

    .menu-btn-upload {
        font-size: 0.875rem;
        padding: 0.6rem 1.25rem;
        border-radius: 10px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 12px rgba(74, 52, 42, 0.18);
    }

    /* Tip Bar */
    .menu-tip-bar {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.85rem 1.1rem;
        background: linear-gradient(90deg, rgba(74, 52, 42, 0.04) 0%, rgba(74, 52, 42, 0.02) 100%);
        border-left: 3px solid var(--primary);
        border-radius: 10px;
        font-size: 0.8125rem;
        color: var(--gray-600);
        margin-bottom: 1.25rem;
    }

    .menu-tip-bar i {
        color: var(--primary);
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    /* Menu Items Grid */
    .menu-items-grid {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* Menu Item Card */
    .menu-item-card {
        display: flex;
        align-items: stretch;
        border-radius: 16px;
        overflow: hidden;
        background: var(--white);
        border: 1.5px solid var(--gray-100);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        user-select: none;
        cursor: grab;
    }

    .menu-item-card:hover {
        border-color: var(--primary-light, #a98467);
        box-shadow: 0 10px 28px rgba(74, 52, 42, 0.1);
        transform: translateY(-2px);
    }

    .menu-item-card:active {
        cursor: grabbing;
    }

    .menu-item-card.is-primary {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(74, 52, 42, 0.08), 0 8px 22px rgba(74, 52, 42, 0.14);
    }

    .menu-item-card.is-dragging {
        opacity: 0.4;
        transform: scale(0.98) rotate(-1deg);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .menu-item-card.drag-over {
        border-color: var(--primary) !important;
        box-shadow: 0 0 0 3px rgba(74, 52, 42, 0.18);
    }

    /* Menu Card Left Bar (drag handle + counter) */
    .menu-item-bar {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 1rem 0.65rem;
        background: linear-gradient(180deg, var(--gray-50) 0%, #fafaf7 100%);
        border-right: 1px solid var(--gray-100);
        flex-shrink: 0;
        min-width: 56px;
    }

    .menu-drag-handle {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--white);
        color: var(--gray-400);
        cursor: grab;
        transition: all 0.2s ease;
        border: 1px solid var(--gray-100);
    }

    .menu-drag-handle:hover {
        color: var(--primary);
        background: rgba(74, 52, 42, 0.05);
    }

    .menu-drag-handle:active {
        cursor: grabbing;
    }

    .menu-item-counter {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .menu-counter-num {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: var(--white);
        color: var(--gray-500);
        font-size: 0.8rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid var(--gray-200);
    }

    .menu-item-card.is-primary .menu-counter-num {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: var(--white);
        border-color: var(--primary);
        box-shadow: 0 2px 6px rgba(74, 52, 42, 0.25);
    }

    /* Menu Card Body */
    .menu-item-body {
        flex: 1;
        padding: 0.75rem 1.25rem 1rem 1.25rem;
        min-width: 0;
    }

    /* Photos Grid */
    .menu-images-sortable {
        display: flex;
        gap: 0.6rem;
        flex-wrap: wrap;
        margin-top: 0.5rem;
    }

    .menu-image-item {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        animation: menuThumbIn 0.3s ease;
    }

    .menu-image-thumb {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid var(--gray-200);
        cursor: grab;
        flex-shrink: 0;
        transition: all 0.25s ease;
        background: var(--gray-50);
    }

    .menu-image-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        pointer-events: none;
    }

    .menu-image-thumb:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
    }

    .menu-image-thumb.is-dragging {
        opacity: 0.4;
        cursor: grabbing;
        transform: scale(0.92) rotate(2deg);
    }

    .menu-image-thumb.drag-over {
        border-color: var(--primary) !important;
        box-shadow: 0 0 0 3px rgba(74, 52, 42, 0.3);
    }

    .menu-image-remove {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.3rem 0.6rem;
        border-radius: 8px;
        background: rgba(239, 68, 68, 0.08);
        color: #DC2626;
        border: 1.5px solid rgba(239, 68, 68, 0.15);
        cursor: pointer;
        font-size: 0.7rem;
        font-weight: 600;
        transition: all 0.2s ease;
        align-self: flex-start;
    }

    .menu-image-remove i {
        font-size: 0.75rem;
    }

    .menu-image-remove:hover {
        background: #DC2626;
        color: var(--white);
        border-color: #DC2626;
        transform: scale(1.05);
        box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
    }

    .menu-photo-tip {
        font-size: 0.7rem;
        color: var(--gray-400);
        margin: 0.5rem 0 0 0;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .menu-photo-tip i {
        font-size: 0.6rem;
    }

    /* Empty Photos */
    .menu-empty-photos {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.85rem;
        background: var(--gray-50);
        border: 1px dashed var(--gray-200);
        border-radius: 10px;
        font-size: 0.75rem;
        color: var(--gray-400);
        margin-top: 0.5rem;
    }

    .menu-empty-photos i {
        font-size: 0.85rem;
    }

    /* Order Status */
    .menu-order-status {
        margin-top: 1rem;
        padding: 0.6rem 1rem;
        background: rgba(74, 52, 42, 0.04);
        border-radius: 10px;
        font-size: 0.8125rem;
        color: var(--gray-500);
        display: none;
        align-items: center;
        gap: 0.5rem;
    }

    /* Empty State */
    .menu-empty-state {
        text-align: center;
        padding: 3rem 1.5rem;
        background: linear-gradient(180deg, var(--gray-50) 0%, transparent 100%);
        border-radius: 16px;
        border: 1.5px dashed var(--gray-200);
    }

    .menu-empty-illustration {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(74, 52, 42, 0.08) 0%, rgba(74, 52, 42, 0.04) 100%);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 1.25rem;
    }

    .menu-empty-state h4 {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--gray-700);
        margin: 0 0 0.4rem 0;
    }

    .menu-empty-state p {
        font-size: 0.875rem;
        color: var(--gray-500);
        margin: 0 0 1.25rem 0;
        max-width: 360px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.5;
    }

    /* ── Menu Images Uploader ── */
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

    /* Responsive */
    @media (max-width: 640px) {
        .menu-section-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .menu-add-btn {
            align-self: stretch;
            justify-content: center;
        }
        .menu-item-bar {
            padding: 0.75rem 0.5rem;
            min-width: 50px;
        }
        .menu-item-body {
            padding: 0.85rem 1rem;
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
        const initialLat = {{ $cafe->latitude ?? -7.4150 }};
        const initialLng = {{ $cafe->longitude ?? 109.2450 }};
        const map = L.map('admin-map').setView([initialLat, initialLng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        let marker = L.marker([initialLat, initialLng]).addTo(map);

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

                // Regex for coordinates in URL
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

    window.toggleEdit = function(id) {
        const form = document.getElementById('edit-form-' + id);
        if (!form) return;
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    };
});

// ── Gallery Drag-to-Reorder (event delegation) ──
(function() {
    function initGalleryDnD() {
        const container = document.getElementById('gallerySortable');
        const statusEl = document.getElementById('galleryOrderStatus');
        if (!container) {
            console.warn('[Gallery DnD] #gallerySortable not found');
            return;
        }
        const items = container.querySelectorAll('.gallery-sortable-item');
        if (items.length === 0) {
            console.warn('[Gallery DnD] No .gallery-sortable-item found');
            return;
        }
        console.log('[Gallery DnD] Init with', items.length, 'items');

        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '{{ csrf_token() }}';
        const orderUrl = '{{ route('admin.gallery.order', $cafe) }}';

        let draggedItem = null;

        function findItem(el) {
            while (el && el !== container) {
                if (el.classList && el.classList.contains('gallery-sortable-item')) return el;
                el = el.parentNode;
            }
            return null;
        }

        function updateBadges() {
            container.querySelectorAll('.gallery-sortable-item').forEach((item, idx) => {
                item.classList.toggle('is-primary', idx === 0);
                item.style.border = idx === 0 ? '1.5px solid var(--primary)' : '1.5px solid var(--gray-100)';

                let badge = item.querySelector('.gallery-primary-badge');
                if (idx === 0 && !badge) {
                    badge = document.createElement('span');
                    badge.className = 'gallery-primary-badge';
                    badge.textContent = 'Utama';
                    item.insertBefore(badge, item.firstChild);
                } else if (idx !== 0 && badge) {
                    badge.remove();
                }
            });
        }

        async function persistOrder() {
            const order = Array.from(container.querySelectorAll('.gallery-sortable-item'))
                .map(item => parseInt(item.dataset.id));

            if (statusEl) {
                statusEl.style.display = 'block';
                statusEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan urutan...';
            }

            try {
                const response = await fetch(orderUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ order }),
                });

                if (!response.ok) throw new Error('Network error: ' + response.status);

                if (statusEl) {
                    statusEl.innerHTML = '<i class="fas fa-check-circle" style="color: #16a34a;"></i> Urutan tersimpan';
                    setTimeout(() => { statusEl.style.display = 'none'; }, 2000);
                }
            } catch (err) {
                console.error('[Gallery DnD] persist failed:', err);
                if (statusEl) {
                    statusEl.innerHTML = '<i class="fas fa-exclamation-circle" style="color: #dc2626;"></i> Gagal menyimpan urutan';
                    setTimeout(() => { statusEl.style.display = 'none'; }, 3000);
                }
            }
        }

        // Event delegation on container
        container.addEventListener('dragstart', function(e) {
            const item = findItem(e.target);
            if (!item) return;
            draggedItem = item;
            item.classList.add('is-dragging');
            try {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', item.dataset.id);
                const img = item.querySelector('img');
                if (img) e.dataTransfer.setDragImage(img, 0, 0);
            } catch (_) {}
        });

        container.addEventListener('dragend', function(e) {
            const item = findItem(e.target);
            if (item) item.classList.remove('is-dragging');
            container.querySelectorAll('.gallery-sortable-item').forEach(t => t.classList.remove('drag-over'));
            draggedItem = null;
        });

        container.addEventListener('dragover', function(e) {
            e.preventDefault();
            try { e.dataTransfer.dropEffect = 'move'; } catch (_) {}
            const item = findItem(e.target);
            if (item && item !== draggedItem) {
                // Clear others
                container.querySelectorAll('.gallery-sortable-item.drag-over').forEach(t => {
                    if (t !== item) t.classList.remove('drag-over');
                });
                item.classList.add('drag-over');
            }
        });

        container.addEventListener('dragleave', function(e) {
            const item = findItem(e.target);
            if (item) item.classList.remove('drag-over');
        });

        container.addEventListener('drop', function(e) {
            e.preventDefault();
            const item = findItem(e.target);
            if (!item) return;
            item.classList.remove('drag-over');
            if (!draggedItem || item === draggedItem) return;

            const rect = item.getBoundingClientRect();
            const after = (e.clientY - rect.top) > rect.height / 2;

            if (after && item.nextSibling === draggedItem) return;
            if (!after && item.previousSibling === draggedItem) return;

            if (after) {
                container.insertBefore(draggedItem, item.nextSibling);
            } else {
                container.insertBefore(draggedItem, item);
            }

            updateBadges();
            persistOrder();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGalleryDnD);
    } else {
        initGalleryDnD();
    }
})();

// ── Menu Items Drag-to-Reorder (event delegation) ──
(function() {
    function initMenuDnD() {
        const container = document.getElementById('menuItemsSortable');
        const statusEl = document.getElementById('menuOrderStatus');
        if (!container) {
            console.warn('[Menu DnD] #menuItemsSortable not found');
            return;
        }
        const items = container.querySelectorAll('.menu-item-card');
        if (items.length === 0) {
            console.warn('[Menu DnD] No .menu-item-card found');
            return;
        }
        console.log('[Menu DnD] Init with', items.length, 'items');

        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '{{ csrf_token() }}';
        const orderUrl = '{{ route('admin.menus.order', $cafe) }}';

        let draggedItem = null;

        function findItem(el) {
            while (el && el !== container) {
                if (el.classList && el.classList.contains('menu-item-card')) return el;
                el = el.parentNode;
            }
            return null;
        }

        function updateBadges() {
            container.querySelectorAll('.menu-item-card').forEach((item, idx) => {
                item.classList.toggle('is-primary', idx === 0);
                const counterEl = item.querySelector('.menu-counter-num');
                if (counterEl) counterEl.textContent = String(idx + 1);
                // Remove inline border (use CSS class only)
                item.style.border = '';
            });
        }

        async function persistOrder() {
            const order = Array.from(container.querySelectorAll('.menu-item-card'))
                .map(item => parseInt(item.dataset.id));

            if (statusEl) {
                statusEl.style.display = 'block';
                statusEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan urutan menu...';
            }

            try {
                const response = await fetch(orderUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ order }),
                });

                if (!response.ok) throw new Error('Network error: ' + response.status);

                if (statusEl) {
                    statusEl.innerHTML = '<i class="fas fa-check-circle" style="color: #16a34a;"></i> Urutan menu tersimpan';
                    setTimeout(() => { statusEl.style.display = 'none'; }, 2000);
                }
            } catch (err) {
                console.error('[Menu DnD] persist failed:', err);
                if (statusEl) {
                    statusEl.innerHTML = '<i class="fas fa-exclamation-circle" style="color: #dc2626;"></i> Gagal menyimpan urutan';
                    setTimeout(() => { statusEl.style.display = 'none'; }, 3000);
                }
            }
        }

        container.addEventListener('dragstart', function(e) {
            const item = findItem(e.target);
            if (!item) return;
            draggedItem = item;
            item.classList.add('is-dragging');
            try {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', item.dataset.id);
            } catch (_) {}
        });

        container.addEventListener('dragend', function(e) {
            const item = findItem(e.target);
            if (item) item.classList.remove('is-dragging');
            container.querySelectorAll('.menu-item-card').forEach(t => t.classList.remove('drag-over'));
            draggedItem = null;
        });

        container.addEventListener('dragover', function(e) {
            e.preventDefault();
            try { e.dataTransfer.dropEffect = 'move'; } catch (_) {}
            const item = findItem(e.target);
            if (item && item !== draggedItem) {
                container.querySelectorAll('.menu-item-card.drag-over').forEach(t => {
                    if (t !== item) t.classList.remove('drag-over');
                });
                item.classList.add('drag-over');
            }
        });

        container.addEventListener('dragleave', function(e) {
            const item = findItem(e.target);
            if (item) item.classList.remove('drag-over');
        });

        container.addEventListener('drop', function(e) {
            e.preventDefault();
            const item = findItem(e.target);
            if (!item) return;
            item.classList.remove('drag-over');
            if (!draggedItem || item === draggedItem) return;

            const rect = item.getBoundingClientRect();
            const after = (e.clientY - rect.top) > rect.height / 2;

            if (after && item.nextSibling === draggedItem) return;
            if (!after && item.previousSibling === draggedItem) return;

            if (after) {
                container.insertBefore(draggedItem, item.nextSibling);
            } else {
                container.insertBefore(draggedItem, item);
            }

            updateBadges();
            persistOrder();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMenuDnD);
    } else {
        initMenuDnD();
    }
})();

// ── Menu Images Drag-to-Reorder (event delegation) ──
(function() {
    function initMenuImagesDnD() {
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '{{ csrf_token() }}';
        const containers = document.querySelectorAll('.menu-images-sortable');
        if (containers.length === 0) {
            console.warn('[MenuImages DnD] No .menu-images-sortable containers');
            return;
        }
        console.log('[MenuImages DnD] Init with', containers.length, 'containers');

        function findThumb(container, el) {
            while (el && el !== container) {
                if (el.classList && el.classList.contains('menu-image-thumb')) return el;
                el = el.parentNode;
            }
            return null;
        }

        containers.forEach(container => {
            let draggedImg = null;

            container.addEventListener('dragstart', function(e) {
                const item = findThumb(container, e.target);
                if (!item) return;
                draggedImg = item;
                item.classList.add('is-dragging');
                try {
                    e.dataTransfer.effectAllowed = 'move';
                    e.dataTransfer.setData('text/plain', item.dataset.id);
                } catch (_) {}
            });

            container.addEventListener('dragend', function(e) {
                const item = findThumb(container, e.target);
                if (item) item.classList.remove('is-dragging');
                container.querySelectorAll('.menu-image-thumb').forEach(t => t.classList.remove('drag-over'));
                draggedImg = null;
            });

            container.addEventListener('dragover', function(e) {
                e.preventDefault();
                try { e.dataTransfer.dropEffect = 'move'; } catch (_) {}
                const item = findThumb(container, e.target);
                if (item && item !== draggedImg) {
                    container.querySelectorAll('.menu-image-thumb.drag-over').forEach(t => {
                        if (t !== item) t.classList.remove('drag-over');
                    });
                    item.classList.add('drag-over');
                }
            });

            container.addEventListener('dragleave', function(e) {
                const item = findThumb(container, e.target);
                if (item) item.classList.remove('drag-over');
            });

            container.addEventListener('drop', function(e) {
                e.preventDefault();
                const item = findThumb(container, e.target);
                if (!item) return;
                item.classList.remove('drag-over');
                if (!draggedImg || item === draggedImg) return;

                const rect = item.getBoundingClientRect();
                const after = (e.clientY - rect.top) > rect.height / 2;

                if (after && item.nextSibling === draggedImg) return;
                if (!after && item.previousSibling === draggedImg) return;

                if (after) {
                    container.insertBefore(draggedImg, item.nextSibling);
                } else {
                    container.insertBefore(draggedImg, item);
                }

                    // Clear inline border style
                    container.querySelectorAll('.menu-image-thumb').forEach((thumb) => {
                        thumb.style.border = '';
                    });

                // Persist order via AJAX
                const menuId = container.dataset.menuId;
                const orderUrl = '{{ route('admin.menus.images.order', [$cafe, ':menuId']) }}'.replace(':menuId', menuId);
                const order = Array.from(container.querySelectorAll('.menu-image-thumb'))
                    .map(it => parseInt(it.dataset.id));

                fetch(orderUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ order }),
                }).catch(err => console.error('Failed to save image order:', err));
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMenuImagesDnD);
    } else {
        initMenuImagesDnD();
    }
})();

// ── Remove Menu Image via AJAX (event delegation) ──
(function() {
    function initRemoveHandler() {
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.menu-image-remove');
            if (!btn) return;
            e.preventDefault();
            const menuId = btn.dataset.menuId;
            const imageId = btn.dataset.imageId;
            if (!confirm('Hapus foto ini?')) return;

            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '{{ csrf_token() }}';

            fetch("{{ route('admin.menus.images.destroy', ['menuItem' => ':menuId', 'image' => ':imageId']) }}".replace(':menuId', menuId).replace(':imageId', imageId), {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            }).then(res => {
                if (res.ok || res.status === 200) {
                    btn.closest('.menu-image-thumb').remove();
                }
            }).catch(err => console.error('Failed to delete image:', err));
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initRemoveHandler);
    } else {
        initRemoveHandler();
    }
})();

// ── Menu Images Preview (before upload) ──
(function() {
    const input = document.getElementById('menuImagesInput');
    const preview = document.getElementById('menuImagesPreview');
    const uploader = document.getElementById('menuImagesUploader');
    const trigger = uploader ? uploader.querySelector('.menu-images-trigger') : null;
    if (!input || !preview) return;
    let files = [];

    function addFiles(newFiles) {
        files = [...files, ...newFiles];
        renderPreviews();
    }

    input.addEventListener('change', function() {
        addFiles(Array.from(input.files));
    });

    // Drag & drop support
    if (trigger) {
        ['dragenter', 'dragover'].forEach(evt => {
            trigger.addEventListener(evt, function(e) {
                e.preventDefault();
                e.stopPropagation();
                trigger.style.borderColor = 'var(--primary)';
                trigger.style.background = 'var(--gray-100)';
            });
        });
        ['dragleave', 'drop'].forEach(evt => {
            trigger.addEventListener(evt, function(e) {
                e.preventDefault();
                e.stopPropagation();
                trigger.style.borderColor = '';
                trigger.style.background = '';
            });
        });
        trigger.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            if (dt && dt.files && dt.files.length) {
                addFiles(Array.from(dt.files));
            }
        });
    }

    function renderPreviews() {
        preview.innerHTML = '';
        if (files.length === 0) return;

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

        let countEl = document.getElementById('menuImagesCount');
        if (!countEl) {
            countEl = document.createElement('p');
            countEl.id = 'menuImagesCount';
            countEl.className = 'menu-images-count';
            preview.after(countEl);
        }
        countEl.innerHTML = `<i class="fas fa-image"></i> ${files.length} foto siap diupload`;
    }

    // Remove preview handler (event delegation)
    preview.addEventListener('click', function(e) {
        const btn = e.target.closest('.remove-thumb');
        if (!btn) return;
        const removeIdx = parseInt(btn.dataset.idx);
        files.splice(removeIdx, 1);
        renderPreviews();
    });
})();
</script>
@endpush

@endsection