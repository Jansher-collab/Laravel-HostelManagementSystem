{{-- resources/views/complaints/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Complaint Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('complaints.index') }}" class="text-decoration-none">Complaints</a></li>
    <li class="breadcrumb-item active">Details</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Complaint Details</div></div>
    <div class="d-flex gap-2">
        @if(auth()->user()->isAdmin())
        <a href="{{ route('complaints.edit', $complaint) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Update Status</a>
        @endif
        <a href="{{ route('complaints.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>
</div>
<div class="row"><div class="col-md-8">
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h5 class="fw-700 mb-1">{{ $complaint->complaint_type }}</h5>
            <div style="font-size:.82rem;color:#64748b">Submitted by {{ $complaint->student->name }} on {{ $complaint->complaint_date->format('d M Y') }}</div>
        </div>
        <span class="badge bg-{{ $complaint->status_badge }} fs-6">{{ ucfirst(str_replace('_',' ',$complaint->status)) }}</span>
    </div>
    <div class="mb-4">
        <div style="font-size:.78rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px">Description</div>
        <p style="font-size:.9rem;line-height:1.6;color:#374151">{{ $complaint->description }}</p>
    </div>
    @if($complaint->resolution_note)
    <div class="p-3 rounded" style="background:#f0fdf4;border-left:4px solid #10b981">
        <div style="font-size:.78rem;font-weight:700;color:#065f46;margin-bottom:6px">RESOLUTION</div>
        <p style="font-size:.875rem;color:#065f46;margin:0">{{ $complaint->resolution_note }}</p>
        @if($complaint->resolved_date)
        <div style="font-size:.75rem;color:#6ee7b7;margin-top:6px">Resolved on {{ $complaint->resolved_date->format('d M Y') }}</div>
        @endif
    </div>
    @endif
</div>
</div></div>
@endsection