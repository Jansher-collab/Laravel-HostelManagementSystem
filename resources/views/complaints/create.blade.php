{{-- resources/views/complaints/create.blade.php --}}
@extends('layouts.app')
@section('title', 'New Complaint')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('complaints.index') }}" class="text-decoration-none">Complaints</a></li>
    <li class="breadcrumb-item active">New</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Submit Complaint</div></div>
    <a href="{{ route('complaints.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-lg-6">
<div class="card"><div class="card-body p-4">
<form method="POST" action="{{ route('complaints.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Student <span class="text-danger">*</span></label>
        <select class="form-select @error('student_id') is-invalid @enderror" name="student_id">
            <option value="">Select Student</option>
            @foreach($students as $s)
            <option value="{{ $s->id }}" {{ old('student_id')==$s->id?'selected':'' }}>{{ $s->name }} — {{ $s->registration_no }}</option>
            @endforeach
        </select>
        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Complaint Type <span class="text-danger">*</span></label>
        <select class="form-select @error('complaint_type') is-invalid @enderror" name="complaint_type">
            <option value="">Select Type</option>
            @foreach($types as $t)
            <option value="{{ $t }}" {{ old('complaint_type')===$t?'selected':'' }}>{{ $t }}</option>
            @endforeach
        </select>
        @error('complaint_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Complaint Date <span class="text-danger">*</span></label>
        <input type="date" class="form-control @error('complaint_date') is-invalid @enderror"
               name="complaint_date" value="{{ old('complaint_date', now()->toDateString()) }}">
        @error('complaint_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-4">
        <label class="form-label">Description <span class="text-danger">*</span></label>
        <textarea class="form-control @error('description') is-invalid @enderror"
                  name="description" rows="4" placeholder="Describe the issue in detail...">{{ old('description') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="d-flex gap-2 pt-3 border-top">
        <button type="submit" class="btn btn-primary px-4">Submit Complaint</button>
        <a href="{{ route('complaints.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
</div></div>
</div></div>
@endsection