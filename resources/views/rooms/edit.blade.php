{{-- resources/views/rooms/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Room')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('rooms.index') }}" class="text-decoration-none">Rooms</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Edit Room: {{ $room->room_number }}</div></div>
    <a href="{{ route('rooms.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-lg-6">
<div class="card"><div class="card-body p-4">
<form method="POST" action="{{ route('rooms.update', $room) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Hostel Block</label>
        <select class="form-select" name="hostel_block_id">
            @foreach($blocks as $b)
            <option value="{{ $b->id }}" {{ old('hostel_block_id',$room->hostel_block_id)==$b->id?'selected':'' }}>{{ $b->block_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Room Number</label>
        <input type="text" class="form-control" name="room_number" value="{{ old('room_number',$room->room_number) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Capacity (beds)</label>
        <input type="number" class="form-control" name="capacity" value="{{ old('capacity',$room->capacity) }}" min="1" max="10">
    </div>
    <div class="mb-4">
        <label class="form-label">Status</label>
        <select class="form-select" name="status">
            <option value="available"   {{ old('status',$room->status)==='available'?'selected':'' }}>Available</option>
            <option value="full"        {{ old('status',$room->status)==='full'?'selected':'' }}>Full</option>
            <option value="maintenance" {{ old('status',$room->status)==='maintenance'?'selected':'' }}>Maintenance</option>
        </select>
    </div>
    <div class="d-flex gap-2 pt-3 border-top">
        <button type="submit" class="btn btn-primary px-4">Update Room</button>
        <a href="{{ route('rooms.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
</div></div>
</div></div>
@endsection