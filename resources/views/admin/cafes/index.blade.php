@extends('layouts.admin')

@section('page-title', 'Kelola Kafe')
@section('page-description', 'Kelola semua data kafe')

@push('styles')
<style>
    .filter-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
        padding: 1rem 1.25rem;
        background: linear-gradient(135deg, #fafaf9 0%, #f5f5f4 100%);
        border: 1px solid rgba(74, 52, 42, 0.06);
        border-radius: 16px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    }

    .filter-left {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex: 1;
        flex-wrap: wrap;
    }

    .search-input-wrap {
        position: relative;
        flex: 1;
        min-width: 220px;
        max-width: 360px;
    }

    .search-input-wrap i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-400);
        font-size: 0.875rem;
        pointer-events: none;
    }

    .search-input-wrap input {
        width: 100%;
        padding: 0.7rem 1rem 0.7rem 2.5rem;
        border: 1.5px solid var(--gray-200);
        border-radius: 12px;
        background: var(--white);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.9rem;
        transition: all 0.2s;
    }

    .search-input-wrap input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(74, 52, 42, 0.08);
    }

    /* Segmented Control / Filter Pills */
    .filter-pills {
        display: inline-flex;
        background: var(--white);
        border: 1.5px solid var(--gray-200);
        border-radius: 12px;
        padding: 4px;
        gap: 2px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }

    .filter-pill {
        padding: 0.45rem 0.95rem;
        border: none;
        background: transparent;
        border-radius: 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.825rem;
        font-weight: 600;
        color: var(--gray-500);
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        white-space: nowrap;
        text-decoration: none;
    }

    .filter-pill:hover {
        color: var(--coffee-dark);
        background: var(--gray-50);
    }

    .filter-pill.active {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: var(--white);
        box-shadow: 0 2px 8px rgba(74, 52, 42, 0.25);
    }

    .filter-pill .pill-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        opacity: 0.6;
    }

    .filter-pill.active .pill-dot {
        opacity: 1;
    }

    /* Custom Select */
    .modern-select {
        position: relative;
        display: inline-block;
    }

    .modern-select select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding: 0.6rem 2.4rem 0.6rem 1rem;
        border: 1.5px solid var(--gray-200);
        border-radius: 12px;
        background: var(--white);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--gray-700);
        cursor: pointer;
        transition: all 0.2s;
        min-width: 150px;
    }

    .modern-select select:hover {
        border-color: var(--gray-300);
    }

    .modern-select select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(74, 52, 42, 0.08);
    }

    .modern-select::after {
        content: "";
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 0;
        height: 0;
        border-left: 4px solid transparent;
        border-right: 4px solid transparent;
        border-top: 5px solid var(--gray-500);
        pointer-events: none;
    }

    .modern-select i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-400);
        font-size: 0.8rem;
        pointer-events: none;
    }

    .modern-select.with-icon select {
        padding-left: 2.4rem;
    }
</style>
@endpush

@section('content')
<div class="card">
    <div class="card-body">
        {{-- Modern Filter Bar --}}
        <form action="{{ request()->has('trashed') && request('trashed') === 'only' ? route('admin.cafes.trashed') : route('admin.cafes.index') }}" method="GET" id="cafeFilterForm">
            <div class="filter-bar">
                <div class="filter-left">
                    {{-- Search --}}
                    <div class="search-input-wrap">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Cari nama kafe, kota, atau alamat..." value="{{ request('search') }}" onkeydown="if(event.key === 'Enter') this.form.submit()">
                    </div>

                    {{-- Status Filter Pills (auto-submit on click) --}}
                    <div class="filter-pills">
                        <button type="submit" name="status" value="" class="filter-pill {{ request('status') === null || request('status') === '' ? 'active' : '' }}">
                            <span class="pill-dot"></span> Semua
                        </button>
                        <button type="submit" name="status" value="active" class="filter-pill {{ request('status') === 'active' ? 'active' : '' }}">
                            <span class="pill-dot"></span> Aktif
                        </button>
                        <button type="submit" name="status" value="pending" class="filter-pill {{ request('status') === 'pending' ? 'active' : '' }}">
                            <span class="pill-dot"></span> Pending
                        </button>
                        <button type="submit" name="status" value="inactive" class="filter-pill {{ request('status') === 'inactive' ? 'active' : '' }}">
                            <span class="pill-dot"></span> Tidak Aktif
                        </button>
                    </div>

                    {{-- Trashed filter (modern select) --}}
                    <div class="modern-select with-icon">
                        <i class="fas fa-trash-alt"></i>
                        <select name="trashed" onchange="this.form.submit()">
                            <option value="">Semua Kafe</option>
                            <option value="only" {{ request('trashed') === 'only' ? 'selected' : '' }}>Hanya yang Dihapus</option>
                        </select>
                    </div>
                </div>

                <a href="{{ route('admin.cafes.create') }}" class="btn btn-primary" style="white-space: nowrap; flex-shrink: 0; padding: 0.65rem 1.25rem;">
                    <i class="fas fa-plus"></i>
                    Tambah Kafe
                </a>
            </div>
        </form>

        <table class="table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kota</th>
                    <th>Harga</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cafes as $cafe)
                <tr>
                    <td>
                        <img src="{{ $cafe->image_url }}"
                             alt="{{ $cafe->name }}"
                             style="width: 56px; height: 56px; object-fit: cover; border-radius: 12px;">
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $cafe->name }}</div>
                        <div style="font-size: 0.75rem; color: var(--gray-400);">{{ Str::limit($cafe->address, 30) }}</div>
                        @if($cafe->trashed())
                            <div style="font-size: 0.7rem; color: var(--warning);"><i class="fas fa-trash-alt"></i> Dihapus</div>
                        @endif
                    </td>
                    <td>{{ $cafe->city }}</td>
                    <td>
                        <span class="badge badge-neutral">{{ $cafe->price_range }}</span>
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.375rem;">
                            <i class="fas fa-star" style="color: #F59E0B; font-size: 0.75rem;"></i>
                            <span style="font-weight: 600;">{{ number_format($cafe->average_rating ?? 0, 1) }}</span>
                            <span style="color: var(--gray-400); font-size: 0.75rem;">({{ $cafe->review_count ?? 0 }})</span>
                        </div>
                    </td>
                    <td>
                        @if($cafe->trashed())
                            <span class="badge badge-warning">Dihapus</span>
                        @elseif($cafe->status === 'active')
                            <span class="badge badge-success">Aktif</span>
                        @elseif($cafe->status === 'pending')
                            <span class="badge badge-secondary">Pending</span>
                        @else
                            <span class="badge badge-danger">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            @if($cafe->trashed())
                                <form action="{{ route('admin.cafes.restore', $cafe) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="btn btn-icon btn-ghost" title="Pulihkan" onclick="return confirm('Pulihkan kafe ini?')" style="color: var(--success);">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.cafes.force-delete', $cafe) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-icon btn-ghost" title="Hapus Permanen" onclick="return confirm('Hapus permanen? Tindakan ini tidak bisa dibatalkan.')" style="color: var(--danger);">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('admin.cafes.show', $cafe) }}" class="btn btn-icon btn-ghost" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.cafes.edit', $cafe) }}" class="btn btn-icon btn-ghost" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.cafes.destroy', $cafe) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-icon btn-ghost" title="Hapus" onclick="return confirmDelete()" style="color: var(--danger);">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 4rem; color: var(--gray-400);">
                        <i class="fas fa-store" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                        <p>Belum ada data kafe</p>
                        <a href="{{ route('admin.cafes.create') }}" class="btn btn-primary btn-sm" style="margin-top: 1rem;">
                            <i class="fas fa-plus"></i>
                            Tambah Kafe
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{ $cafes->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection