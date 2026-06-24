@extends('layouts.admin')

@section('page-title', 'Detail Review')
@section('page-description', 'Lihat detail review')

@section('content')
<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem;">
            <div>
                <h2>Review untuk {{ $review->cafe->name }}</h2>
                <p style="color: var(--gray-500); margin-top: 0.25rem;">
                    oleh {{ $review->user->name }} pada {{ $review->created_at->format('d M Y H:i') }}
                </p>
            </div>
            @if($review->status === 'approved')
                <span class="badge badge-success">Disetujui</span>
            @elseif($review->status === 'pending')
                <span class="badge badge-warning">Pending</span>
            @else
                <span class="badge badge-danger">Ditolak</span>
            @endif
        </div>

        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
            <span style="font-weight: 500;">Rating:</span>
            @for($i = 1; $i <= 5; $i++)
                <i class="fas fa-star" style="color: {{ $i <= $review->rating ? '#F59E0B' : '#E5E7EB' }}; font-size: 1.25rem;"></i>
            @endfor
            <span style="font-weight: 600; color: #F59E0B;">{{ $review->rating }}/5</span>
        </div>

        @if($review->comment)
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 0.5rem; color: var(--gray-500);">Komentar</h4>
            <div style="padding: 1rem; background: var(--gray-100); border-radius: 8px; line-height: 1.8;">
                {{ $review->comment }}
            </div>
        </div>
        @endif

        @if($review->images->count() > 0)
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 0.5rem; color: var(--gray-500);">Foto ({{ $review->images->count() }})</h4>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 0.75rem;">
                @foreach($review->images as $img)
                <div style="border-radius: 8px; overflow: hidden; border: 1px solid rgba(74,52,42,0.1); aspect-ratio: 1/1;">
                    <img src="{{ $img->image_url }}" alt="Review photo" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
            <form action="{{ route('admin.reviews.update', $review) }}" method="POST" style="display: inline;">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="approved">
                <button type="submit" class="btn btn-primary" {{ $review->status === 'approved' ? 'disabled' : '' }}>
                    <i class="fas fa-check"></i>
                    Setujui
                </button>
            </form>
            <form action="{{ route('admin.reviews.update', $review) }}" method="POST" style="display: inline;">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="rejected">
                <button type="submit" class="btn btn-secondary" {{ $review->status === 'rejected' ? 'disabled' : '' }}>
                    <i class="fas fa-times"></i>
                    Tolak
                </button>
            </form>
        </div>

        <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>
</div>
@endsection