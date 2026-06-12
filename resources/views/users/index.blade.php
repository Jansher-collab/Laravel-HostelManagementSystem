{{-- resources/views/users/index.blade.php --}}
@extends('layouts.app')
@section('title', 'User Management')
@section('breadcrumb')<li class="breadcrumb-item active">Users</li>@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">User Management</div>
        <div class="page-subtitle">Manage admin and staff accounts</div>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add User</a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>User</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,{{ $user->isAdmin()?'#3b82f6,#8b5cf6':'#64748b,#94a3b8' }});display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0">
                                {{ substr($user->name,0,1) }}
                            </div>
                            <div class="fw-600">{{ $user->name }}
                                @if($user->id === auth()->id())
                                <span class="badge bg-info ms-1" style="font-size:.65rem">You</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="font-size:.85rem;color:#64748b">{{ $user->email }}</td>
                    <td>
                        <span class="badge bg-{{ $user->isAdmin()?'primary':'secondary' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td style="font-size:.82rem;color:#64748b">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user) }}" class="d-inline"
                                  onsubmit="return confirm('Delete user {{ $user->name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-5">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-transparent">{{ $users->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection