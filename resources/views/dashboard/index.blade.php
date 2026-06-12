{{-- resources/views/dashboard/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <div class="page-title">Welcome back, {{ auth()->user()->name }}</div>
        <div class="page-subtitle">Here's what's happening in your hostel today — {{ now()->format('l, d F Y') }}</div>
    </div>
</div>

{{-- Stat Cards Row 1 --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card" style="background:linear-gradient(135deg,#eff6ff,#dbeafe)">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="value text-primary">{{ number_format($stats['total_students']) }}</div>
                    <div class="label text-primary">Total Students</div>
                </div>
                <div class="icon-wrap bg-primary bg-opacity-15">
                    <i class="bi bi-people text-primary"></i>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top border-primary border-opacity-25">
                <a href="{{ route('students.index') }}" class="text-primary text-decoration-none" style="font-size:.78rem;font-weight:600">View All <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7)">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="value text-success">{{ number_format($stats['available_rooms']) }}</div>
                    <div class="label text-success">Available Rooms</div>
                </div>
                <div class="icon-wrap bg-success bg-opacity-15">
                    <i class="bi bi-door-open text-success"></i>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top border-success border-opacity-25">
                <a href="{{ route('rooms.index') }}?status=available" class="text-success text-decoration-none" style="font-size:.78rem;font-weight:600">View Rooms <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card" style="background:linear-gradient(135deg,#fef9ec,#fef3c7)">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="value text-warning">{{ number_format($stats['pending_complaints']) }}</div>
                    <div class="label text-warning">Pending Complaints</div>
                </div>
                <div class="icon-wrap bg-warning bg-opacity-15">
                    <i class="bi bi-chat-square-dots text-warning"></i>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top border-warning border-opacity-25">
                <a href="{{ route('complaints.index') }}?status=pending" class="text-warning text-decoration-none" style="font-size:.78rem;font-weight:600">View All <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card" style="background:linear-gradient(135deg,#fdf2f8,#fce7f3)">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="value" style="color:#9333ea">PKR {{ number_format($stats['total_payments'], 0) }}</div>
                    <div class="label" style="color:#9333ea">Revenue Collected</div>
                </div>
                <div class="icon-wrap" style="background:rgba(147,51,234,.1)">
                    <i class="bi bi-credit-card" style="color:#9333ea"></i>
                </div>
            </div>
            <div class="mt-2 pt-2" style="border-top:1px solid rgba(147,51,234,.2)">
                <a href="{{ route('payments.index') }}" style="font-size:.78rem;font-weight:600;color:#9333ea;text-decoration:none">View Payments <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

{{-- Secondary stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-2">
        <div class="card p-3 text-center">
            <div class="fw-700" style="font-size:1.5rem;color:#0f172a">{{ $stats['total_rooms'] }}</div>
            <div style="font-size:.78rem;color:#64748b">Total Rooms</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card p-3 text-center">
            <div class="fw-700" style="font-size:1.5rem;color:#0f172a">{{ $stats['occupied_rooms'] }}</div>
            <div style="font-size:.78rem;color:#64748b">Full Rooms</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card p-3 text-center">
            <div class="fw-700 text-danger" style="font-size:1.5rem">{{ $stats['maintenance_rooms'] }}</div>
            <div style="font-size:.78rem;color:#64748b">Maintenance</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card p-3 text-center">
            <div class="fw-700 text-info" style="font-size:1.5rem">{{ $stats['active_allocations'] }}</div>
            <div style="font-size:.78rem;color:#64748b">Active Allocations</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card p-3 text-center">
            <div class="fw-700 text-warning" style="font-size:1.5rem">{{ $stats['pending_payments'] }}</div>
            <div style="font-size:.78rem;color:#64748b">Pending Payments</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card p-3 text-center">
            <div class="fw-700 text-primary" style="font-size:1.5rem">{{ $stats['total_visitors'] }}</div>
            <div style="font-size:.78rem;color:#64748b">Visitors Today</div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Recent Students --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-700">Recent Students</h6>
                <a href="{{ route('students.index') }}" class="btn btn-sm btn-light">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentStudents as $student)
                    <div class="list-group-item border-0 px-4 py-3">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0">
                                {{ substr($student->name,0,1) }}
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-600" style="font-size:.875rem">{{ $student->name }}</div>
                                <div style="font-size:.75rem;color:#64748b">{{ $student->registration_no }} · {{ $student->department }}</div>
                            </div>
                            <span class="badge bg-{{ $student->gender === 'male' ? 'primary' : 'danger' }} bg-opacity-10 text-{{ $student->gender === 'male' ? 'primary' : 'danger' }}">
                                {{ ucfirst($student->gender) }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center text-muted">No students yet</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Pending Complaints --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-700">Pending Complaints</h6>
                <a href="{{ route('complaints.index') }}?status=pending" class="btn btn-sm btn-light">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentComplaints as $complaint)
                    <div class="list-group-item border-0 px-4 py-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-600" style="font-size:.875rem">{{ $complaint->complaint_type }}</div>
                                <div style="font-size:.75rem;color:#64748b">{{ $complaint->student->name }}</div>
                            </div>
                            <div style="font-size:.72rem;color:#94a3b8">{{ $complaint->complaint_date->diffForHumans() }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center text-muted">No pending complaints 🎉</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Payments --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-700">Recent Payments</h6>
                <a href="{{ route('payments.index') }}" class="btn btn-sm btn-light">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentPayments as $payment)
                    <div class="list-group-item border-0 px-4 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-600" style="font-size:.875rem">{{ $payment->student->name }}</div>
                                <div style="font-size:.75rem;color:#64748b">{{ $payment->month }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-700" style="font-size:.875rem">PKR {{ number_format($payment->amount) }}</div>
                                <span class="badge bg-{{ $payment->status_badge }}" style="font-size:.68rem">{{ ucfirst($payment->payment_status) }}</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center text-muted">No payments yet</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



