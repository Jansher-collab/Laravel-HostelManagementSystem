{{-- resources/views/allocations/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Allocation Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('allocations.index') }}" class="text-decoration-none">Allocations</a></li>
    <li class="breadcrumb-item active">Details</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Allocation Details</div></div>
    <div class="d-flex gap-2">
        @if(auth()->user()->isAdmin())
        <a href="{{ route('allocations.edit', $allocation) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Edit</a>
        @endif
        <a href="{{ route('allocations.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card p-4">
            <h6 class="fw-700 mb-3">Student Info</h6>
            <div class="mb-2" style="font-size:.85rem"><span class="text-muted">Name:</span> <strong>{{ $allocation->student->name }}</strong></div>
            <div class="mb-2" style="font-size:.85rem"><span class="text-muted">Reg No:</span> <strong>{{ $allocation->student->registration_no }}</strong></div>
            <div style="font-size:.85rem"><span class="text-muted">Department:</span> <strong>{{ $allocation->student->department }}</strong></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4">
            <h6 class="fw-700 mb-3">Room Info</h6>
            <div class="mb-2" style="font-size:.85rem"><span class="text-muted">Block:</span> <strong>{{ $allocation->room->hostelBlock->block_name }}</strong></div>
            <div class="mb-2" style="font-size:.85rem"><span class="text-muted">Room:</span> <strong>{{ $allocation->room->room_number }}</strong></div>
            <div class="mb-2" style="font-size:.85rem"><span class="text-muted">Allocated:</span> <strong>{{ $allocation->allocation_date->format('d M Y') }}</strong></div>
            @if($allocation->vacate_date)
            <div class="mb-2" style="font-size:.85rem"><span class="text-muted">Vacated:</span> <strong>{{ $allocation->vacate_date->format('d M Y') }}</strong></div>
            @endif
            <div style="font-size:.85rem"><span class="text-muted">Status:</span>
                <span class="badge bg-{{ $allocation->status==='active'?'success':($allocation->status==='vacated'?'secondary':'info') }}">
                    {{ ucfirst($allocation->status) }}
                </span>
            </div>
        </div>
    </div>
</div>
@endsection