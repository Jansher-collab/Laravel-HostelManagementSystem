{{-- resources/views/allocations/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Allocation')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('allocations.index') }}" class="text-decoration-none">Allocations</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Update Allocation</div></div>
    <a href="{{ route('allocations.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-lg-6">
<div class="card"><div class="card-body p-4">
    <div class="alert alert-info mb-4" style="border-radius:10px;border:none;background:#eff6ff;color:#1d4ed8;font-size:.85rem">
        <strong>{{ $allocation->student->name }}</strong> — {{ $allocation->room->hostelBlock->block_name }}, Room {{ $allocation->room->room_number }}
    </div>
    <form method="POST" action="{{ route('allocations.update', $allocation) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Status <span class="text-danger">*</span></label>
            <select class="form-select @error('status') is-invalid @enderror" name="status">
                <option value="active"      {{ old('status',$allocation->status)==='active'?'selected':'' }}>Active</option>
                <option value="vacated"     {{ old('status',$allocation->status)==='vacated'?'selected':'' }}>Vacated</option>
                <option value="transferred" {{ old('status',$allocation->status)==='transferred'?'selected':'' }}>Transferred</option>
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Vacate Date</label>
            <input type="date" class="form-control" name="vacate_date"
                   value="{{ old('vacate_date', $allocation->vacate_date?->format('Y-m-d')) }}">
        </div>
        <div class="mb-4">
            <label class="form-label">Remarks</label>
            <textarea class="form-control" name="remarks" rows="2">{{ old('remarks', $allocation->remarks) }}</textarea>
        </div>
        <div class="d-flex gap-2 pt-3 border-top">
            <button type="submit" class="btn btn-primary px-4">Update Allocation</button>
            <a href="{{ route('allocations.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>
</div></div>
</div></div>
@endsection