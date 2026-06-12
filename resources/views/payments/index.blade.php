{{-- resources/views/payments/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Payments')
@section('breadcrumb')<li class="breadcrumb-item active">Payments</li>@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Payments</div>
        <div class="page-subtitle">Track hostel fee payments</div>
    </div>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('payments.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Payment</a>
    @endif
</div>

{{-- Summary --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <div class="fw-700 text-success" style="font-size:1.4rem">PKR {{ number_format($summary['paid']) }}</div>
            <div style="font-size:.78rem;color:#64748b">Collected</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <div class="fw-700 text-warning" style="font-size:1.4rem">PKR {{ number_format($summary['pending']) }}</div>
            <div style="font-size:.78rem;color:#64748b">Pending</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <div class="fw-700 text-danger" style="font-size:1.4rem">PKR {{ number_format($summary['overdue']) }}</div>
            <div style="font-size:.78rem;color:#64748b">Overdue</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <div class="fw-700 text-primary" style="font-size:1.4rem">PKR {{ number_format($summary['total']) }}</div>
            <div style="font-size:.78rem;color:#64748b">Total Expected</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <div class="input-group" style="max-width:260px">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" name="search"
                       value="{{ request('search') }}" placeholder="Student or month...">
            </div>
            <select class="form-select" name="status" style="max-width:160px">
                <option value="">All Status</option>
                <option value="paid"    {{ request('status')==='paid'?'selected':'' }}>Paid</option>
                <option value="pending" {{ request('status')==='pending'?'selected':'' }}>Pending</option>
                <option value="overdue" {{ request('status')==='overdue'?'selected':'' }}>Overdue</option>
            </select>
            <button class="btn btn-primary">Filter</button>
            @if(request()->hasAny(['search','status']))<a href="{{ route('payments.index') }}" class="btn btn-light">Clear</a>@endif
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Student</th><th>Month</th><th>Amount</th><th>Date</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td>
                        <div class="fw-600">{{ $p->student->name }}</div>
                        <div style="font-size:.75rem;color:#94a3b8">{{ $p->student->registration_no }}</div>
                    </td>
                    <td>{{ $p->month }}</td>
                    <td class="fw-600">PKR {{ number_format($p->amount) }}</td>
                    <td style="font-size:.82rem">{{ $p->payment_date->format('d M Y') }}</td>
                    <td><span class="badge bg-{{ $p->status_badge }}">{{ ucfirst($p->payment_status) }}</span></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('payments.show', $p) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('payments.edit', $p) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('payments.destroy', $p) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this payment?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No payments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
    <div class="card-footer bg-transparent">{{ $payments->withQueryString()->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection