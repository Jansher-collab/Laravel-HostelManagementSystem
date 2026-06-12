{{-- resources/views/blocks/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Hostel Blocks')
@section('breadcrumb')<li class="breadcrumb-item active">Hostel Blocks</li>@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Hostel Blocks</div>
        <div class="page-subtitle">Manage all hostel blocks and their rooms</div>
    </div>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('blocks.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Block</a>
    @endif
</div>

<div class="row g-3">
    @forelse($blocks as $block)
    @php
        $totalRooms = $block->rooms->count();
        $available  = $block->rooms->where('status','available')->count();
        $full       = $block->rooms->where('status','full')->count();
        $maint      = $block->rooms->where('status','maintenance')->count();
        $totalBeds  = $block->rooms->sum('capacity');
        $occBeds    = $block->rooms->sum('occupied_beds');
        $occPct     = $totalBeds > 0 ? round($occBeds/$totalBeds*100) : 0;
    @endphp
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#3b82f6,#8b5cf6);display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-building text-white fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-700 mb-0">{{ $block->block_name }}</h6>
                            <div style="font-size:.78rem;color:#64748b">{{ $totalRooms }} rooms · {{ $totalBeds }} beds</div>
                        </div>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm" style="border-radius:10px">
                            <li><a class="dropdown-item" href="{{ route('blocks.show', $block) }}"><i class="bi bi-eye me-2"></i>View</a></li>
                            @if(auth()->user()->isAdmin())
                            <li><a class="dropdown-item" href="{{ route('blocks.edit', $block) }}"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('blocks.destroy', $block) }}" onsubmit="return confirm('Delete this block and all its rooms?')">
                                    @csrf @method('DELETE')
                                    <button class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                                </form>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
                @if($block->description)
                <p style="font-size:.82rem;color:#64748b;margin-bottom:12px">{{ $block->description }}</p>
                @endif
                <div class="d-flex gap-2 mb-3">
                    <span class="badge bg-success bg-opacity-10 text-success">{{ $available }} Available</span>
                    <span class="badge bg-danger bg-opacity-10 text-danger">{{ $full }} Full</span>
                    <span class="badge bg-warning bg-opacity-10 text-warning">{{ $maint }} Maint.</span>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-1" style="font-size:.78rem">
                        <span class="text-muted">Occupancy</span>
                        <span class="fw-600">{{ $occPct }}%</span>
                    </div>
                    <div class="progress" style="height:6px;border-radius:4px">
                        <div class="progress-bar bg-{{ $occPct>80?'danger':($occPct>50?'warning':'success') }}"
                             style="width:{{ $occPct }}%" role="progressbar"></div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top py-2 px-4">
                <a href="{{ route('blocks.show', $block) }}" class="btn btn-sm btn-light w-100">View Rooms</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="card p-5 text-center text-muted">
        <i class="bi bi-building fs-1 d-block mb-2 opacity-25"></i>No blocks created yet.
        @if(auth()->user()->isAdmin())<br><a href="{{ route('blocks.create') }}" class="btn btn-primary mt-3">Add First Block</a>@endif
    </div></div>
    @endforelse
</div>
@if($blocks->hasPages())
<div class="mt-3">{{ $blocks->links('pagination::bootstrap-5') }}</div>
@endif
@endsection