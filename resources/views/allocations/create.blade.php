{{-- resources/views/allocations/create.blade.php --}}
@extends('layouts.app')
@section('title', 'New Allocation')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('allocations.index') }}" class="text-decoration-none">Allocations</a></li>
    <li class="breadcrumb-item active">New</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Allocate Room</div></div>
    <a href="{{ route('allocations.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-lg-6">
<div class="card"><div class="card-body p-4">
<form method="POST" action="{{ route('allocations.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Student <span class="text-danger">*</span></label>
        <select class="form-select @error('student_id') is-invalid @enderror" name="student_id">
            <option value="">Select Student (unallocated)</option>
            @foreach($students as $s)
            <option value="{{ $s->id }}" {{ old('student_id')==$s->id?'selected':'' }}>
                {{ $s->name }} — {{ $s->registration_no }}
            </option>
            @endforeach
        </select>
        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Room <span class="text-danger">*</span></label>
        <select class="form-select @error('room_id') is-invalid @enderror" name="room_id">
            <option value="">Select Available Room</option>
            @foreach($rooms as $r)
            <option value="{{ $r->id }}" {{ old('room_id')==$r->id?'selected':'' }}>
                {{ $r->hostelBlock->block_name }} — {{ $r->room_number }}
                ({{ $r->available_beds }} bed(s) free)
            </option>
            @endforeach
        </select>
        @error('room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Allocation Date <span class="text-danger">*</span></label>
        <input type="date" class="form-control @error('allocation_date') is-invalid @enderror"
               name="allocation_date" value="{{ old('allocation_date', now()->toDateString()) }}">
        @error('allocation_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-4">
        <label class="form-label">Remarks</label>
        <textarea class="form-control" name="remarks" rows="2">{{ old('remarks') }}</textarea>
    </div>
    <div class="d-flex gap-2 pt-3 border-top">
        <button type="submit" class="btn btn-primary px-4">Allocate Room</button>
        <a href="{{ route('allocations.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
</div></div>
</div></div>
@endsection