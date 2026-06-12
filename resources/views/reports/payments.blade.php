{{-- resources/views/reports/payments.blade.php --}}
@extends('layouts.app')
@section('title', 'Payment Report')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}" class="text-decoration-none">Reports</a></li>
    <li class="breadcrumb-item active">Payments</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Payment Summary Report</div>
        <div class="page-subtitle">Year: {{ $year }}</div>
    </div>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-2">
            <select class="form-select" name="year" style="max-width:120px">
                @foreach($years as $y)
                <option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary">Filter</button>
        </form>
        <button class="btn btn-light" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
        <a href="{{ route('reports.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3 text-center">
        <div class="fw-700 text-success" style="font-size:1.5rem">PKR {{ number_format($summary['total_revenue']) }}</div>
        <div style="font-size:.78rem;color:#64748b">Total Revenue</div>
    </div></div>
    <div class="col-md-3"><div class="card p-3 text-center">
        <div class="fw-700 text-warning" style="font-size:1.5rem">PKR {{ number_format($summary['pending_amount']) }}</div>
        <div style="font-size:.78rem;color:#64748b">Pending</div>
    </div></div>
    <div class="col-md-3"><div class="card p-3 text-center">
        <div class="fw-700 text-danger" style="font-size:1.5rem">PKR {{ number_format($summary['overdue_amount']) }}</div>
        <div style="font-size:.78rem;color:#64748b">Overdue</div>
    </div></div>
    <div class="col-md-3"><div class="card p-3 text-center">
        <div class="fw-700 text-primary" style="font-size:1.5rem">{{ $summary['paid_count'] }} / {{ $summary['total_records'] }}</div>
        <div style="font-size:.78rem;color:#64748b">Paid Records</div>
    </div></div>
</div>

<div class="card">
    <div class="card-header"><h6 class="fw-700 mb-0">Monthly Breakdown ({{ $year }})</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Month</th><th>Paid Amount</th><th>Paid Count</th><th>Pending Amount</th><th>Overdue Amount</th></tr>
            </thead>
            <tbody>
                @forelse($monthly as $month => $entries)
                @php
                    $paid    = $entries->where('payment_status','paid')->first();
                    $pending = $entries->where('payment_status','pending')->first();
                    $overdue = $entries->where('payment_status','overdue')->first();
                @endphp
                <tr>
                    <td class="fw-600">{{ $month }}</td>
                    <td class="text-success">PKR {{ number_format($paid?->total ?? 0) }}</td>
                    <td>{{ $paid?->count ?? 0 }} payments</td>
                    <td class="text-warning">PKR {{ number_format($pending?->total ?? 0) }}</td>
                    <td class="text-danger">PKR {{ number_format($overdue?->total ?? 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No payment data for {{ $year }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection