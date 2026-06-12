{{-- resources/views/rooms/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Add Room')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('rooms.index') }}" class="text-decoration-none">Rooms</a></li>
    <li class="breadcrumb-item active">Add</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Add New Room</div></div>
    <a href="{{ route('rooms.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-lg-6">
<div class="card"><div class="card-body p-4">
<form method="POST" action="{{ route('rooms.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Hostel Block <span class="text-danger">*</span></label>
        <select class="form-select @error('hostel_block_id') is-invalid @enderror" name="hostel_block_id">
            <option value="">Select Block</option>
            @foreach($blocks as $b)
            <option value="{{ $b->id }}" {{ old('hostel_block_id')==$b->id?'selected':'' }}>{{ $b->block_name }}</option>
            @endforeach
        </select>
        @error('hostel_block_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Room Number <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('room_number') is-invalid @enderror"
               name="room_number" value="{{ old('room_number') }}" placeholder="e.g. A-01">
        @error('room_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Capacity (beds) <span class="text-danger">*</span></label>
        <input type="number" class="form-control @error('capacity') is-invalid @enderror"
               name="capacity" value="{{ old('capacity', 2) }}" min="1" max="10">
        @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-4">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select class="form-select @error('status') is-invalid @enderror" name="status">
            <option value="available" {{ old('status','available')==='available'?'selected':'' }}>Available</option>
            <option value="maintenance" {{ old('status')==='maintenance'?'selected':'' }}>Maintenance</option>
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="d-flex gap-2 pt-3 border-top">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Save Room</button>
        <a href="{{ route('rooms.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
</div></div>
</div></div>
@endsection