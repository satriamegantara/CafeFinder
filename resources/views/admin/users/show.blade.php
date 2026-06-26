@extends('layouts.admin')

@section('page-title', 'Detail User: ' . $user->name)
@section('page-description', 'Lihat detail dan aktivitas user')

@push('styles')
<style>
.user-detail-grid {
    display: grid;
    grid-template-columns: 360px 1fr;
    gap: 2rem;
}

@media (max-width: 900px) {
    .user-detail-grid {
        grid-template-columns: 1fr;
    }

    .user-card {
        padding: 1.5rem;
    }
}

.user-card {
    background: var(--white);
    border-radius: 24px;
    border: 1px solid var(--gray-100);
    padding: 2rem;
    text-align: center;
}

.user-avatar-large {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-weight: 700;
    font-size: 2.5rem;
    margin: 0 auto 1.5rem;
}

.user-name-large {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 0.25rem;
}

.user-email {
    color: var(--gray-500);
    margin-bottom: 1rem;
}

.user-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin: 1.5rem 0;
    padding: 1.5rem 0;
    border-top: 1px solid var(--gray-100);
    border-bottom: 1px solid var(--gray-100);
}

.user-stat {
    text-align: center;
}

.user-stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-800);
}

.user-stat-label {
    font-size: 0.8125rem;
    color: var(--gray-400);
}

.user-role-form {
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--gray-100);
}

.role-select-wrapper {
    display: flex;
    gap: 0.75rem;
    align-items: center;
    justify-content: center;
}

.role-select-wrapper select {
    flex: 1;
}
</style>
@endpush

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-left"></i>
        Kembali
    </a>
</div>

<div class="user-detail-grid">
    {{-- Left Column --}}
    <div>
        <div class="user-card">
            <div class="user-avatar-large">{{ substr($user->name, 0, 1) }}</div>
            <h2 class="user-name-large">{{ $user->name }}</h2>
            <p class="user-email">{{ $user->email }}</p>

            @if($user->role === 'admin')
                <span class="badge badge-success" style="font-size: 0.875rem; padding: 0.5rem 1.25rem;">Administrator</span>
            @else
                <span class="badge badge-neutral" style="font-size: 0.875rem; padding: 0.5rem 1.25rem;">Member</span>
            @endif

            <div class="user-stats">
                <div class="user-stat">
                    <div class="user-stat-value">{{ $user->reviews_count }}</div>
                    <div class="user-stat-label">Total Review</div>
                </div>
                <div class="user-stat">
                    <div class="user-stat-value">{{ $user->created_at->format('d M Y') }}</div>
                    <div class="user-stat-label">Bergabung</div>
                </div>
            </div>

            @if($user->id !== auth()->id())
            <div class="user-role-form">
                <label class="form-label" style="text-align: center; margin-bottom: 0.75rem;">Ubah Role</label>
                <form action="{{ route('admin.users.update', $user) }}" method="POST" class="role-select-wrapper">
                    @csrf
                    @method('PUT')
                    <select name="role" class="form-control">
                        <option value="member" {{ $user->role === 'member' ? 'selected' : '' }}>Member</option>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-save"></i>
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>

    {{-- Right Column - Reviews --}}
    <div class="card">
        <div class="card-body">
            <h3 style="font-size: 1.125rem; margin-bottom: 1.5rem;">Review oleh {{ $user->name }}</h3>

            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @forelse($reviews as $review)
                <div style="padding: 1.25rem; background: var(--gray-50); border-radius: 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                        <a href="{{ route('admin.cafes.show', $review->cafe) }}" style="font-weight: 600; color: var(--primary);">
                            {{ $review->cafe->name }}
                        </a>
                        <div style="display: flex; gap: 0.25rem;">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star" style="font-size: 0.75rem; color: {{ $i <= $review->rating ? '#F59E0B' : '#E5E7EB' }};"></i>
                            @endfor
                        </div>
                    </div>
                    @if($review->comment)
                    <p style="color: var(--gray-600); line-height: 1.6;">{{ $review->comment }}</p>
                    @endif
                    <div style="margin-top: 0.5rem; font-size: 0.75rem; color: var(--gray-400);">
                        {{ $review->created_at->format('d M Y') }}
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 3rem; color: var(--gray-400);">
                    <i class="fas fa-comment-dots" style="font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                    <p>User belum membuat review</p>
                </div>
                @endforelse
            </div>

            {{ $reviews->links('vendor.pagination.custom') }}
        </div>
    </div>
</div>
@endsection