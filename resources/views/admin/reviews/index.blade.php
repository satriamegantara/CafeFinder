@extends('layouts.admin')

@section('page-title', 'Kelola Review')
@section('page-description', 'Kelola semua review dari pengguna')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.reviews.index') }}" method="GET" class="search-bar">
            <select name="status">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="btn btn-secondary">
                <i class="fas fa-filter"></i>
                Filter
            </button>
            @if(request('status'))
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost">
                <i class="fas fa-times"></i>
                Reset
            </a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table resp-table">
                <thead>
                    <tr>
                        <th>Kafe</th>
                        <th>User</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                    <tr>
                        <td data-label="Kafe">
                            @if($review->cafe)
                                <a href="{{ route('admin.cafes.show', $review->cafe) }}" style="color: var(--primary); font-weight: 500;">
                                    {{ $review->cafe->name }}
                                </a>
                            @else
                                <span style="color: var(--gray-400);">Kafe dihapus</span>
                            @endif
                        </td>
                        <td data-label="User">
                            @if($review->user)
                                {{ $review->user->name }}
                            @else
                                <span style="color: var(--gray-400);">User dihapus</span>
                            @endif
                        </td>
                        <td data-label="Rating">
                            <div style="display: flex; gap: 0.25rem;">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star" style="font-size: 0.625rem; color: {{ $i <= $review->rating ? '#F59E0B' : '#E5E7EB' }};"></i>
                                @endfor
                            </div>
                        </td>
                        <td data-label="Comment">
                            <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $review->comment }}">
                                {{ Str::limit($review->comment, 40) }}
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
                        <td data-label="Aksi">
                            <div class="actions">
                                <form action="{{ route('admin.reviews.update', $review) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()" style="padding: 0.375rem 0.75rem; border: 1.5px solid var(--gray-200); border-radius: 10px; font-size: 0.8125rem; cursor: pointer;">
                                        <option value="pending" {{ $review->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ $review->status === 'approved' ? 'selected' : '' }}>Setuju</option>
                                        <option value="rejected" {{ $review->status === 'rejected' ? 'selected' : '' }}>Tolak</option>
                                    </select>
                                </form>
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-icon btn-ghost" title="Hapus" onclick="return confirmDelete()" style="color: var(--danger);">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 4rem; color: var(--gray-400);">
                            <i class="fas fa-star" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>Belum ada review</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $reviews->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection