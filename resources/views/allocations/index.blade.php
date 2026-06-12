{{-- resources/views/allocations/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Room Allocations')
@section('breadcrumb')<li class="breadcrumb-item active">Allocations</li>@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Room Allocations</div>
        <div class="page-subtitle">Track all student room assignments</div>
    </div>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('allocations.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New Allocation</a>
    @endif
</div>
<div class="card">
    <div class="card-header">
        <form method="GET" class="d-flex gap-2">
            <div class="input-group" style="max-width:300px">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" name="search"
                       value="{{ request('search') }}" placeholder="Student name or reg no...">
            </div>
            <button class="btn btn-primary">Search</button>
            @if(request('search'))<a href="{{ route('allocations.index') }}" class="btn btn-light">Clear</a>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Student</th><th>Block</th><th>Room</th><th>Allocated On</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($allocations as $a)
                <tr>
                    <td>
                        <div class="fw-600">{{ $a->student->name }}</div>
                        <div style="font-size:.75rem;color:#94a3b8">{{ $a->student->registration_no }}</div>
                    </td>
                    <td>{{ $a->room->hostelBlock->block_name }}</td>
                    <td>{{ $a->room->room_number }}</td>
                    <td style="font-size:.82rem">{{ $a->allocation_date->format('d M Y') }}</td>
                    <td>
                        <span class="badge bg-{{ $a->status==='active'?'success':($a->status==='vacated'?'secondary':'info') }}">
                            {{ ucfirst($a->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('allocations.show', $a) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('allocations.edit', $a) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('allocations.destroy', $a) }}" class="d-inline"
                                  onsubmit="return confirm('Remove this allocation?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No allocations found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($allocations->hasPages())
    <div class="card-footer bg-transparent">{{ $allocations->withQueryString()->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection