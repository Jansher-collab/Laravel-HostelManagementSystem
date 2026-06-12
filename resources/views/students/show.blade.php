{{-- resources/views/students/show.blade.php --}}
@extends('layouts.app')
@section('title', $student->name)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('students.index') }}" class="text-decoration-none">Students</a></li>
    <li class="breadcrumb-item active">Profile</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">Student Profile</div>
    <div class="d-flex gap-2">
        @if(auth()->user()->isAdmin())
        <a href="{{ route('students.edit', $student) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Edit</a>
        @endif
        <a href="{{ route('students.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>
</div>

<div class="row g-3">
    {{-- Profile Card --}}
    <div class="col-lg-4">
        <div class="card p-4 text-center">
            <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:2rem;margin:0 auto 16px">
                {{ substr($student->name,0,1) }}
            </div>
            <h5 class="fw-700 mb-1">{{ $student->name }}</h5>
            <div style="font-size:.85rem;color:#64748b">{{ $student->department }}</div>
            <div class="mt-2">
                <span class="badge bg-{{ $student->gender==='male'?'primary':($student->gender==='female'?'danger':'secondary') }}">
                    {{ ucfirst($student->gender) }}
                </span>
                @if($student->activeAllocation)
                <span class="badge bg-success ms-1">Allocated</span>
                @else
                <span class="badge bg-secondary ms-1">Not Allocated</span>
                @endif
            </div>
            <hr>
            <div class="text-start" style="font-size:.85rem">
                <div class="mb-2"><i class="bi bi-person-badge text-muted me-2"></i>{{ $student->registration_no }}</div>
                <div class="mb-2"><i class="bi bi-card-text text-muted me-2"></i>{{ $student->cnic }}</div>
                <div class="mb-2"><i class="bi bi-telephone text-muted me-2"></i>{{ $student->phone }}</div>
                <div class="mb-2"><i class="bi bi-envelope text-muted me-2"></i>{{ $student->email }}</div>
                <div class="mb-2"><i class="bi bi-geo-alt text-muted me-2"></i>{{ $student->address }}</div>
                <div><i class="bi bi-calendar text-muted me-2"></i>Joined {{ $student->admission_date->format('d M Y') }}</div>
            </div>
        </div>
        {{-- Room Info --}}
        <div class="card mt-3 p-3">
            <h6 class="fw-700 mb-3">Room Assignment</h6>
            @if($student->activeAllocation)
            <div style="font-size:.85rem">
                <div class="mb-1"><span class="text-muted">Block:</span> <strong>{{ $student->activeAllocation->room->hostelBlock->block_name }}</strong></div>
                <div class="mb-1"><span class="text-muted">Room:</span> <strong>{{ $student->activeAllocation->room->room_number }}</strong></div>
                <div class="mb-1"><span class="text-muted">Since:</span> <strong>{{ $student->activeAllocation->allocation_date->format('d M Y') }}</strong></div>
            </div>
            @else
            <p class="text-muted mb-0" style="font-size:.85rem">No active room allocation.</p>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('allocations.create') }}" class="btn btn-sm btn-primary mt-2">Allocate Room</a>
            @endif
            @endif
        </div>
    </div>

    {{-- Tabs --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header p-0">
                <ul class="nav nav-tabs border-0 px-3 pt-2" id="studentTabs">
                    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#payments">Payments ({{ $student->payments->count() }})</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#complaints">Complaints ({{ $student->complaints->count() }})</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#visitors">Visitors ({{ $student->visitors->count() }})</a></li>
                </ul>
            </div>
            <div class="tab-content">
                {{-- Payments Tab --}}
                <div class="tab-pane fade show active" id="payments">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light"><tr><th>Month</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($student->payments as $p)
                                <tr>
                                    <td>{{ $p->month }}</td>
                                    <td>PKR {{ number_format($p->amount) }}</td>
                                    <td>{{ $p->payment_date?->format('d M Y') ?? '—' }}</td>
                                    <td><span class="badge bg-{{ $p->status_badge }}">{{ ucfirst($p->payment_status) }}</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No payment records</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Complaints Tab --}}
                <div class="tab-pane fade" id="complaints">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light"><tr><th>Type</th><th>Description</th><th>Date</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($student->complaints as $c)
                                <tr>
                                    <td>{{ $c->complaint_type }}</td>
                                    <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $c->description }}</td>
                                    <td>{{ $c->complaint_date->format('d M Y') }}</td>
                                    <td><span class="badge bg-{{ $c->status_badge }}">{{ ucfirst(str_replace('_',' ',$c->status)) }}</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No complaints</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Visitors Tab --}}
                <div class="tab-pane fade" id="visitors">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light"><tr><th>Visitor</th><th>Relation</th><th>Date</th><th>Check In</th><th>Check Out</th></tr></thead>
                            <tbody>
                                @forelse($student->visitors as $v)
                                <tr>
                                    <td>{{ $v->visitor_name }}</td>
                                    <td>{{ $v->relation ?? '—' }}</td>
                                    <td>{{ $v->visit_date->format('d M Y') }}</td>
                                    <td>{{ $v->check_in->format('h:i A') }}</td>
                                    <td>{{ $v->check_out?->format('h:i A') ?? '<span class="badge bg-warning text-dark">Inside</span>' }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No visitors recorded</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection