{{-- resources/views/blocks/show.blade.php --}}
@extends('layouts.app')
@section('title', $block->block_name)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('blocks.index') }}" class="text-decoration-none">Blocks</a></li>
    <li class="breadcrumb-item active">{{ $block->block_name }}</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">{{ $block->block_name }}</div>
        <div class="page-subtitle">{{ $block->description }}</div>
    </div>
    <div class="d-flex gap-2">
        @if(auth()->user()->isAdmin())
        <a href="{{ route('blocks.edit', $block) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Edit</a>
        @endif
        <a href="{{ route('blocks.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-700">Rooms in {{ $block->block_name }}</h6>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('rooms.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Room</a>
        @endif
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Room No</th><th>Capacity</th><th>Occupied</th><th>Available</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($block->rooms as $room)
                <tr>
                    <td class="fw-600">{{ $room->room_number }}</td>
                    <td>{{ $room->capacity }} bed(s)</td>
                    <td>{{ $room->occupied_beds }}</td>
                    <td>{{ $room->available_beds }}</td>
                    <td>
                        <span class="badge bg-{{ $room->status==='available'?'success':($room->status==='full'?'danger':'warning') }}">
                            {{ ucfirst($room->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No rooms in this block yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection