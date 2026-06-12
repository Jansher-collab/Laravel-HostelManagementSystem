{{-- resources/views/complaints/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Complaints')
@section('breadcrumb')<li class="breadcrumb-item active">Complaints</li>@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Complaints</div>
        <div class="page-subtitle">Manage student complaints and resolutions</div>
    </div>
    <a href="{{ route('complaints.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New Complaint</a>
</div>
<div class="card">
    <div class="card-header">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <div class="input-group" style="max-width:260px">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" name="search"
                       value="{{ request('search') }}" placeholder="Student or type...">
            </div>
            <select class="form-select" name="status" style="max-width:160px">
                <option value="">All Status</option>
                <option value="pending"     {{ request('status')==='pending'?'selected':'' }}>Pending</option>
                <option value="in_progress" {{ request('status')==='in_progress'?'selected':'' }}>In Progress</option>
                <option value="resolved"    {{ request('status')==='resolved'?'selected':'' }}>Resolved</option>
                <option value="rejected"    {{ request('status')==='rejected'?'selected':'' }}>Rejected</option>
            </select>
            <button class="btn btn-primary">Filter</button>
            @if(request()->hasAny(['search','status']))<a href="{{ route('complaints.index') }}" class="btn btn-light">Clear</a>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Student</th><th>Type</th><th>Description</th><th>Date</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($complaints as $c)
                <tr>
                    <td>
                        <div class="fw-600">{{ $c->student->name }}</div>
                        <div style="font-size:.75rem;color:#94a3b8">{{ $c->student->registration_no }}</div>
                    </td>
                    <td>{{ $c->complaint_type }}</td>
                    <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $c->description }}</td>
                    <td style="font-size:.82rem">{{ $c->complaint_date->format('d M Y') }}</td>
                    <td>
                        <span class="badge bg-{{ $c->status_badge }}">
                            {{ ucfirst(str_replace('_',' ',$c->status)) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('complaints.show', $c) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('complaints.edit', $c) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('complaints.destroy', $c) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this complaint?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No complaints found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($complaints->hasPages())
    <div class="card-footer bg-transparent">{{ $complaints->withQueryString()->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection