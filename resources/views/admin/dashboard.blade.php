@extends('layouts.admin')

@section('page-title', 'Dashboard')
@section('page-description', 'Selamat datang di panel admin CafeFinder')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-store"></i>
        </div>
        <div class="stat-value">{{ $stats['total_cafes'] }}</div>
        <div class="stat-label">Total Kafe</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-star"></i>
        </div>
        <div class="stat-value">{{ $stats['total_reviews'] }}</div>
        <div class="stat-label">Total Review</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-value">{{ $stats['pending_reviews'] }}</div>
        <div class="stat-label">Review Pending</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-value">{{ $stats['total_users'] }}</div>
        <div class="stat-label">Total User</div>
    </div>
</div>

<div class="resp-two-col" style="grid-template-columns: 2fr 1fr;">
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-center justify-between resp-page-header-row" style="margin-bottom: 1.5rem;">
                <h3 style="font-size: 1.125rem; margin: 0;">Review Terbaru</h3>
                <a href="{{ route('admin.reviews.index') }}" style="color: var(--primary); font-size: 0.875rem; font-weight: 600;">Lihat semua</a>
            </div>
            <div class="table-responsive">
            <table class="table resp-table">
                <thead>
                    <tr>
                        <th>Kafe</th>
                        <th>User</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_reviews as $review)
                    <tr>
                        <td data-label="Kafe" style="font-weight: 500;">{{ $review->cafe->name ?? 'Kafe dihapus' }}</td>
                        <td data-label="User">{{ $review->user->name ?? 'User dihapus' }}</td>
                        <td data-label="Rating">
                            <div style="display: flex; align-items: center; gap: 0.25rem;">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star" style="font-size: 0.625rem; color: {{ $i <= $review->rating ? '#F59E0B' : '#E5E7EB' }};"></i>
                                @endfor
                            </div>
                        </td>
                        <td data-label="Status">
                            @if($review->status === 'approved')
                                <span class="badge badge-success">Disetujui</span>
                            @elseif($review->status === 'pending')
                                <span class="badge badge-warning">Pending</span>
                            @else
                                <span class="badge badge-danger">Ditolak</span>
                            @endif
                        </td>
                        <td data-label="Tanggal" style="color: var(--gray-500);">{{ $review->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--gray-400);">Belum ada review</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex align-center justify-between" style="margin-bottom: 1.5rem;">
                <h3 style="font-size: 1.125rem; margin: 0;">Top Kafe</h3>
                <a href="{{ route('admin.cafes.index') }}" style="color: var(--primary); font-size: 0.875rem; font-weight: 600;">Lihat semua</a>
            </div>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                @forelse($top_cafes as $cafe)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--gray-50); border-radius: 14px; transition: all 0.2s;">
                    <div>
                        <div style="font-weight: 600; color: var(--gray-800);">{{ $cafe->name }}</div>
                        <div style="font-size: 0.75rem; color: var(--gray-400);">{{ $cafe->review_count }} review</div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.375rem; color: #F59E0B; font-weight: 700;">
                        <i class="fas fa-star"></i>
                        {{ number_format($cafe->average_rating, 1) }}
                    </div>
                </div>
                @empty
                <p style="text-align: center; color: var(--gray-400); padding: 2rem;">Belum ada kafe</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection