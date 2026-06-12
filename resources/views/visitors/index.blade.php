{{-- resources/views/visitors/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Visitors')
@section('breadcrumb')<li class="breadcrumb-item active">Visitors</li>@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Visitor Log</div>
        <div class="page-subtitle">Track all hostel visitor entries and exits</div>
    </div>
    <a href="{{ route('visitors.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Log Visitor</a>
</div>
<div class="card">
    <div class="card-header">
        <form method="GET" class="d-flex gap-2">
            <div class="input-group" style="max-width:300px">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" name="search"
                       value="{{ request('search') }}" placeholder="Visitor name or student...">
            </div>
            <button class="btn btn-primary">Search</button>
            @if(request('search'))<a href="{{ route('visitors.index') }}" class="btn btn-light">Clear</a>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Visitor</th><th>Visiting</th><th>Relation</th><th>Visit Date</th><th>Check In</th><th>Check Out</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($visitors as $v)
                <tr>
                    <td>
                        <div class="fw-600">{{ $v->visitor_name }}</div>
                        <div style="font-size:.75rem;color:#94a3b8">{{ $v->cnic }}</div>
                    </td>
                    <td>
                        <div class="fw-600">{{ $v->student->name }}</div>
                        <div style="font-size:.75rem;color:#94a3b8">{{ $v->student->registration_no }}</div>
                    </td>
                    <td>{{ $v->relation ?? '—' }}</td>
                    <td style="font-size:.82rem">{{ $v->visit_date->format('d M Y') }}</td>
                    <td style="font-size:.82rem">{{ $v->check_in->format('h:i A') }}</td>
                    <td>
                        @if($v->check_out)
                            <span style="font-size:.82rem">{{ $v->check_out->format('h:i A') }}</span>
                        @else
                            <form method="POST" action="{{ route('visitors.checkout', $v) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-warning">Check Out</button>
                            </form>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('visitors.show', $v) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('visitors.edit', $v) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('visitors.destroy', $v) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this visitor record?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No visitor records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($visitors->hasPages())
    <div class="card-footer bg-transparent">{{ $visitors->withQueryString()->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection