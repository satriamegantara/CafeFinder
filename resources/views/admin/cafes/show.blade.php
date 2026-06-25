@extends('layouts.admin')

@section('page-title', 'Detail Kafe: ' . $cafe->name)
@section('page-description', 'Lihat detail lengkap kafe')

@push('styles')
<style>
.cafe-detail-grid {
    display: grid;
    grid-template-columns: 400px 1fr;
    gap: 2rem;
}

@media (max-width: 900px) {
    .cafe-detail-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
}

.cafe-image-card {
    background: var(--white);
    border-radius: 24px;
    border: 1px solid var(--gray-100);
    overflow: hidden;
}

.cafe-image {
    width: 100%;
    height: 260px;
    object-fit: cover;
}

.cafe-info-card {
    padding: 1.5rem;
}

.cafe-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 0.75rem;
}

.cafe-rating {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}

.cafe-rating-score {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    font-weight: 700;
    font-size: 1.25rem;
}

.cafe-rating-score i {
    color: #F59E0B;
}

.cafe-rating-count {
    color: var(--gray-400);
}

.cafe-meta {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.cafe-meta-item {
    display: flex;
    align-items: flex-start;
    gap: 0.875rem;
}

.cafe-meta-icon {
    width: 40px;
    height: 40px;
    background: rgba(74, 52, 42, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.cafe-meta-icon i {
    color: var(--primary);
    font-size: 0.9375rem;
}

.cafe-meta-label {
    font-size: 0.8125rem;
    color: var(--gray-400);
}

.cafe-meta-value {
    font-weight: 500;
    color: var(--gray-800);
}

.cafe-actions {
    display: flex;
    gap: 0.75rem;
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--gray-100);
}

.reviews-section {
    background: var(--white);
    border-radius: 24px;
    border: 1px solid var(--gray-100);
    padding: 1.5rem;
}

.reviews-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.reviews-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--gray-800);
}
</style>
@endpush

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('admin.cafes.index') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-left"></i>
        Kembali
    </a>
</div>

@if($cafe->trashed())
<div class="alert alert-warning" style="margin-bottom: 1.5rem; border-radius: 12px;">
    <i class="fas fa-exclamation-triangle"></i> Kafe ini telah dihapus (soft-delete). <br>
    <form action="{{ route('admin.cafes.restore', $cafe) }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="btn btn-sm" style="background: rgba(245,158,11,0.15); color: #D97706; border: none; padding: 0.3rem 0.75rem; border-radius: 8px;">
            <i class="fas fa-undo"></i> Pulihkan
        </button>
    </form>
    <form action="{{ route('admin.cafes.force-delete', $cafe) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus permanen? Data tidak bisa dikembalikan.')">
        @csrf
        <button type="submit" class="btn btn-sm" style="background: rgba(239,68,68,0.15); color: #DC2626; border: none; padding: 0.3rem 0.75rem; border-radius: 8px; margin-left: 0.5rem;">
            <i class="fas fa-trash"></i> Hapus Permanen
        </button>
    </form>
</div>
@endif

<div class="cafe-detail-grid">
    {{-- Left Column - Cafe Info --}}
    <div>
        <div class="cafe-image-card">
            <img src="{{ $cafe->image_url }}"
                  alt="{{ $cafe->name }}"
                  class="cafe-image">
            <div class="cafe-info-card">
                <h2 class="cafe-title">{{ $cafe->name }}</h2>

                <div class="cafe-rating">
                    <div class="cafe-rating-score">
                        <i class="fas fa-star"></i>
                        {{ number_format($cafe->average_rating, 1) }}
                    </div>
                    <span class="cafe-rating-count">({{ $cafe->review_count }} review)</span>
                    <span class="badge badge-neutral">{{ $cafe->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}</span>
                </div>

                <div class="cafe-meta">
                    <div class="cafe-meta-item">
                        <div class="cafe-meta-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <div class="cafe-meta-label">Alamat</div>
                            <div class="cafe-meta-value">{{ $cafe->address }}, {{ $cafe->city }}</div>
                        </div>
                    </div>

                    @if($cafe->phone)
                    <div class="cafe-meta-item">
                        <div class="cafe-meta-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <div class="cafe-meta-label">Telepon</div>
                            <div class="cafe-meta-value">{{ $cafe->phone }}</div>
                        </div>
                    </div>
                    @endif

                    @if($cafe->opening_hours)
                    <div class="cafe-meta-item">
                        <div class="cafe-meta-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="cafe-meta-label">Jam Buka</div>
                            <div class="cafe-meta-value">{{ $cafe->opening_hours }}</div>
                        </div>
                    </div>
                    @endif

                    <div class="cafe-meta-item">
                        <div class="cafe-meta-icon">
                            <i class="fas fa-tag"></i>
                        </div>
                        <div>
                            <div class="cafe-meta-label">Range Harga</div>
                            <div class="cafe-meta-value">{{ $cafe->price_range }}</div>
                        </div>
                    </div>
                </div>

                @if($cafe->facilities->count() > 0)
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-100);">
                    <div class="cafe-meta-label" style="margin-bottom: 0.75rem;">Fasilitas</div>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                        @foreach($cafe->facilities as $facility)
                            <span class="badge badge-primary">{{ $facility->name }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($cafe->description)
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-100);">
                    <div class="cafe-meta-label" style="margin-bottom: 0.5rem;">Deskripsi</div>
                    <p style="color: var(--gray-600); line-height: 1.7;">{{ $cafe->description }}</p>
                </div>
                @endif

                <div class="cafe-actions">
                    <a href="{{ route('admin.cafes.edit', $cafe) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i>
                        Edit
                    </a>
                    <form action="{{ route('admin.cafes.destroy', $cafe) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirmDelete()">
                            <i class="fas fa-trash"></i>
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Column - Reviews --}}
    <div class="reviews-section">
        <div class="reviews-header">
            <h3 class="reviews-title">Review ({{ $cafe->reviews->count() }})</h3>
        </div>

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            @forelse($cafe->reviews as $review)
            <div style="padding: 1.25rem; background: var(--gray-50); border-radius: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--white); font-weight: 700;">
                            {{ substr($review->user->name, 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--gray-800);">{{ $review->user->name ?? 'Pengguna Dihapus' }}</div>
                            <div style="font-size: 0.75rem; color: var(--gray-400);">{{ $review->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                    <div style="display: flex; gap: 0.25rem;">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star" style="font-size: 0.75rem; color: {{ $i <= $review->rating ? '#F59E0B' : '#E5E7EB' }};"></i>
                        @endfor
                    </div>
                </div>
                @if($review->comment)
                <p style="color: var(--gray-600); line-height: 1.6;">{{ $review->comment }}</p>
                @endif
                @if($review->images && $review->images->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 0.5rem; margin-top: 0.75rem;">
                    @foreach($review->images as $img)
                    <a href="{{ $img->image_url }}" target="_blank" style="display: block; aspect-ratio: 1/1; border-radius: 8px; overflow: hidden; border: 1px solid var(--gray-100);">
                        <img src="{{ $img->image_url }}" alt="Review photo" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                    </a>
                    @endforeach
                </div>
                @endif
            </div>
            @empty
            <div style="text-align: center; padding: 3rem; color: var(--gray-400);">
                <i class="fas fa-comment-dots" style="font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                <p>Belum ada review</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection