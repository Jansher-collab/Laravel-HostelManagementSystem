{{-- resources/views/visitors/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Visitor Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('visitors.index') }}" class="text-decoration-none">Visitors</a></li>
    <li class="breadcrumb-item active">Details</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Visitor Details</div></div>
    <a href="{{ route('visitors.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-md-6">
<div class="card p-4">
    <h5 class="fw-700 mb-4">{{ $visitor->visitor_name }}</h5>
    <div class="row g-3" style="font-size:.875rem">
        <div class="col-6"><div class="text-muted mb-1">CNIC</div><strong>{{ $visitor->cnic }}</strong></div>
        <div class="col-6"><div class="text-muted mb-1">Phone</div><strong>{{ $visitor->phone }}</strong></div>
        <div class="col-6"><div class="text-muted mb-1">Visiting</div><strong>{{ $visitor->student->name }}</strong></div>
        <div class="col-6"><div class="text-muted mb-1">Relation</div><strong>{{ $visitor->relation ?? '—' }}</strong></div>
        <div class="col-6"><div class="text-muted mb-1">Visit Date</div><strong>{{ $visitor->visit_date->format('d M Y') }}</strong></div>
        <div class="col-6"><div class="text-muted mb-1">Check In</div><strong>{{ $visitor->check_in->format('h:i A') }}</strong></div>
        <div class="col-6">
            <div class="text-muted mb-1">Check Out</div>
            @if($visitor->check_out)
            <strong>{{ $visitor->check_out->format('h:i A') }}</strong>
            @else
            <span class="badge bg-warning text-dark">Still Inside</span>
            @endif
        </div>
        <div class="col-6"><div class="text-muted mb-1">Duration</div><strong>{{ $visitor->duration }}</strong></div>
    </div>
    @if($visitor->purpose)
    <div class="mt-3 pt-3 border-top">
        <div class="text-muted mb-1">Purpose</div>
        <p style="font-size:.875rem">{{ $visitor->purpose }}</p>
    </div>
    @endif
</div>
</div></div>
@endsection