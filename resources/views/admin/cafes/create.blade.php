@extends('layouts.admin')

@section('page-title', 'Tambah Kafe Baru')
@section('page-description', 'Tambahkan data kafe baru')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.cafes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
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

                <div class="form-group" style="grid-column: span 2;">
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
                    <label class="form-label">Gambar Kafe</label>
                    <input type="file" name="image_file" class="form-control" accept="image/*">
                    <p style="font-size: 0.75rem; color: var(--gray-500); margin-top: 0.5rem;">
                        <i class="fas fa-info-circle"></i>
                        Upload gambar untuk tampilan kafe. Tanpa batasan ukuran file.
                    </p>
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
@endsection