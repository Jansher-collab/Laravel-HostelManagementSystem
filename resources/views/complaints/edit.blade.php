{{-- resources/views/complaints/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Update Complaint')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('complaints.index') }}" class="text-decoration-none">Complaints</a></li>
    <li class="breadcrumb-item active">Update</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Update Complaint Status</div></div>
    <a href="{{ route('complaints.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-lg-6">
<div class="card"><div class="card-body p-4">
    <div class="alert mb-4" style="background:#f1f5f9;border:none;border-radius:10px;font-size:.85rem">
        <strong>{{ $complaint->student->name }}</strong> · {{ $complaint->complaint_type }}<br>
        <span class="text-muted">{{ $complaint->complaint_date->format('d M Y') }}</span>
        <p class="mb-0 mt-1">{{ $complaint->description }}</p>
    </div>
<form method="POST" action="{{ route('complaints.update', $complaint) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Complaint Type</label>
        <select class="form-select" name="complaint_type">
            @foreach($types as $t)
            <option value="{{ $t }}" {{ old('complaint_type',$complaint->complaint_type)===$t?'selected':'' }}>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select class="form-select @error('status') is-invalid @enderror" name="status">
            <option value="pending"     {{ old('status',$complaint->status)==='pending'?'selected':'' }}>Pending</option>
            <option value="in_progress" {{ old('status',$complaint->status)==='in_progress'?'selected':'' }}>In Progress</option>
            <option value="resolved"    {{ old('status',$complaint->status)==='resolved'?'selected':'' }}>Resolved</option>
            <option value="rejected"    {{ old('status',$complaint->status)==='rejected'?'selected':'' }}>Rejected</option>
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-4">
        <label class="form-label">Resolution Note</label>
        <textarea class="form-control" name="resolution_note" rows="3"
                  placeholder="Describe action taken or reason for rejection...">{{ old('resolution_note',$complaint->resolution_note) }}</textarea>
    </div>
    <div class="d-flex gap-2 pt-3 border-top">
        <button type="submit" class="btn btn-primary px-4">Update Status</button>
        <a href="{{ route('complaints.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
</div></div>
</div></div>
@endsection