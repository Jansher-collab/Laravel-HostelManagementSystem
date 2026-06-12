{{-- resources/views/visitors/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Log Visitor')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('visitors.index') }}" class="text-decoration-none">Visitors</a></li>
    <li class="breadcrumb-item active">New</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Log New Visitor</div></div>
    <a href="{{ route('visitors.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-lg-7">
<div class="card"><div class="card-body p-4">
<form method="POST" action="{{ route('visitors.store') }}">
    @csrf
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label">Student Being Visited <span class="text-danger">*</span></label>
            <select class="form-select @error('student_id') is-invalid @enderror" name="student_id">
                <option value="">Select Student</option>
                @foreach($students as $s)
                <option value="{{ $s->id }}" {{ old('student_id')==$s->id?'selected':'' }}>{{ $s->name }} — {{ $s->registration_no }}</option>
                @endforeach
            </select>
            @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Visitor Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('visitor_name') is-invalid @enderror"
                   name="visitor_name" value="{{ old('visitor_name') }}">
            @error('visitor_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Relation</label>
            <select class="form-select" name="relation">
                <option value="">Select</option>
                @foreach(['Father','Mother','Sibling','Friend','Uncle','Aunt','Cousin','Other'] as $r)
                <option value="{{ $r }}" {{ old('relation')===$r?'selected':'' }}>{{ $r }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">CNIC <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('cnic') is-invalid @enderror"
                   name="cnic" value="{{ old('cnic') }}" placeholder="42201-1234567-1">
            @error('cnic')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                   name="phone" value="{{ old('phone') }}" placeholder="03001234567">
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Visit Date <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="visit_date" value="{{ old('visit_date', now()->toDateString()) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Check In <span class="text-danger">*</span></label>
            <input type="datetime-local" class="form-control @error('check_in') is-invalid @enderror"
                   name="check_in" value="{{ old('check_in', now()->format('Y-m-d\TH:i')) }}">
            @error('check_in')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Check Out</label>
            <input type="datetime-local" class="form-control" name="check_out" value="{{ old('check_out') }}">
            <div style="font-size:.75rem;color:#94a3b8;margin-top:4px">Leave blank if still inside</div>
        </div>
        <div class="col-12">
            <label class="form-label">Purpose</label>
            <textarea class="form-control" name="purpose" rows="2">{{ old('purpose') }}</textarea>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4 pt-3 border-top">
        <button type="submit" class="btn btn-primary px-4">Log Visitor</button>
        <a href="{{ route('visitors.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
</div></div>
</div></div>
@endsection