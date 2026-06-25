@extends('layouts.admin')

@section('page-title', 'Kelola User')
@section('page-description', 'Kelola semua user dalam sistem')

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.users.index') }}" method="GET" class="search-bar">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau email..."
                    value="{{ request('search') }}" style="min-width: auto;">
                <select name="role">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="member" {{ request('role') === 'member' ? 'selected' : '' }}>Member</option>
                </select>
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-search"></i>
                </button>
                @if(request('search') || request('role'))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table resp-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Review</th>
                            <th>Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td data-label="User">
                                    <div style="display: flex; align-items: center; gap: 0.875rem;">
                                        <div
                                            style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--white); font-weight: 700;">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 600;">{{ $user->name }}</div>
                                            @if($user->id === auth()->id())
                                                <span class="badge badge-primary" style="font-size: 0.625rem;">You</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Email" style="color: var(--gray-500);">{{ $user->email }}</td>
                                <td data-label="Role">
                                    @if($user->role === 'admin')
                                        <span class="badge badge-success">Admin</span>
                                    @else
                                        <span class="badge badge-neutral">Member</span>
                                    @endif
                                </td>
                                <td data-label="Review">{{ $user->reviews_count ?? $user->reviews->count() }}</td>
                                <td data-label="Bergabung" style="color: var(--gray-500);">{{ $user->created_at->format('d M Y') }}</td>
                                <td data-label="Aksi">
                                    <div class="actions">
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-icon btn-ghost"
                                            title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-icon btn-ghost" title="Hapus"
                                                    onclick="return confirmDelete()" style="color: var(--danger);">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 4rem; color: var(--gray-400);">
                                    <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                                    <p>Belum ada user</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $users->links('vendor.pagination.custom') }}
        </div>
    </div>
@endsection