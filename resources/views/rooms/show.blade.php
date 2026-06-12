{{-- resources/views/rooms/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Room '.$room->room_number)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('rooms.index') }}" class="text-decoration-none">Rooms</a></li>
    <li class="breadcrumb-item active">{{ $room->room_number }}</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Room {{ $room->room_number }}</div>
        <div class="page-subtitle">{{ $room->hostelBlock->block_name }}</div>
    </div>
    <div class="d-flex gap-2">
        @if(auth()->user()->isAdmin())
        <a href="{{ route('rooms.edit', $room) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Edit</a>
        @endif
        <a href="{{ route('rooms.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card p-4">
            <h6 class="fw-700 mb-3">Room Details</h6>
            <div class="mb-2" style="font-size:.85rem"><span class="text-muted">Block:</span> <strong>{{ $room->hostelBlock->block_name }}</strong></div>
            <div class="mb-2" style="font-size:.85rem"><span class="text-muted">Room Number:</span> <strong>{{ $room->room_number }}</strong></div>
            <div class="mb-2" style="font-size:.85rem"><span class="text-muted">Capacity:</span> <strong>{{ $room->capacity }} beds</strong></div>
            <div class="mb-2" style="font-size:.85rem"><span class="text-muted">Occupied:</span> <strong>{{ $room->occupied_beds }}</strong></div>
            <div class="mb-3" style="font-size:.85rem"><span class="text-muted">Available:</span> <strong class="text-success">{{ $room->available_beds }}</strong></div>
            <span class="badge bg-{{ $room->status==='available'?'success':($room->status==='full'?'danger':'warning') }} fs-6">
                {{ ucfirst($room->status) }}
            </span>
            <div class="mt-3">
                <div class="d-flex justify-content-between mb-1" style="font-size:.78rem">
                    <span class="text-muted">Occupancy</span>
                    <span class="fw-600">{{ $room->occupancy_percent }}%</span>
                </div>
                <div class="progress" style="height:8px;border-radius:4px">
                    <div class="progress-bar bg-{{ $room->occupancy_percent>80?'danger':($room->occupancy_percent>50?'warning':'success') }}"
                         style="width:{{ $room->occupancy_percent }}%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h6 class="fw-700 mb-0">Current Occupants</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Student</th><th>Reg. No</th><th>Since</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse($room->activeAllocations as $alloc)
                        <tr>
                            <td>
                                <div class="fw-600">{{ $alloc->student->name }}</div>
                                <div style="font-size:.75rem;color:#94a3b8">{{ $alloc->student->department }}</div>
                            </td>
                            <td><code style="font-size:.78rem">{{ $alloc->student->registration_no }}</code></td>
                            <td style="font-size:.82rem">{{ $alloc->allocation_date->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('students.show', $alloc->student) }}" class="btn btn-sm btn-light">View</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No current occupants</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection