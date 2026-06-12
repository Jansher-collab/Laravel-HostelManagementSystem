{{-- resources/views/rooms/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Rooms')
@section('breadcrumb')<li class="breadcrumb-item active">Rooms</li>@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Rooms</div>
        <div class="page-subtitle">Manage all hostel rooms</div>
    </div>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('rooms.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Room</a>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <div class="input-group" style="max-width:260px">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" name="search"
                       value="{{ request('search') }}" placeholder="Room number...">
            </div>
            <select class="form-select" name="status" style="max-width:160px">
                <option value="">All Status</option>
                <option value="available" {{ request('status')==='available'?'selected':'' }}>Available</option>
                <option value="full" {{ request('status')==='full'?'selected':'' }}>Full</option>
                <option value="maintenance" {{ request('status')==='maintenance'?'selected':'' }}>Maintenance</option>
            </select>
            <select class="form-select" name="block_id" style="max-width:160px">
                <option value="">All Blocks</option>
                @foreach($blocks as $b)
                <option value="{{ $b->id }}" {{ request('block_id')==$b->id?'selected':'' }}>{{ $b->block_name }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary">Filter</button>
            @if(request()->hasAny(['search','status','block_id']))
            <a href="{{ route('rooms.index') }}" class="btn btn-light">Clear</a>
            @endif
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Room No</th><th>Block</th><th>Capacity</th><th>Occupied</th><th>Available</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td class="fw-600">{{ $room->room_number }}</td>
                    <td>{{ $room->hostelBlock->block_name }}</td>
                    <td>{{ $room->capacity }}</td>
                    <td>{{ $room->occupied_beds }}</td>
                    <td>
                        <span class="fw-600 {{ $room->available_beds > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $room->available_beds }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $room->status==='available'?'success':($room->status==='full'?'danger':'warning') }} bg-opacity-10 text-{{ $room->status==='available'?'success':($room->status==='full'?'danger':'warning') }}">
                            {{ ucfirst($room->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('rooms.destroy', $room) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this room?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">No rooms found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rooms->hasPages())
    <div class="card-footer bg-transparent">
        {{ $rooms->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection