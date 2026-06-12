{{-- resources/views/payments/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Payment Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('payments.index') }}" class="text-decoration-none">Payments</a></li>
    <li class="breadcrumb-item active">Details</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Payment Receipt</div></div>
    <div class="d-flex gap-2">
        <button class="btn btn-light" onclick="window.print()"><i class="bi bi-printer me-1"></i> Print</button>
        <a href="{{ route('payments.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>
</div>
<div class="row"><div class="col-md-6">
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <h5 class="fw-700">Payment Receipt</h5>
        <span class="badge bg-{{ $payment->status_badge }} fs-6">{{ ucfirst($payment->payment_status) }}</span>
    </div>
    <div class="mb-3 pb-3 border-bottom">
        <div style="font-size:.78rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px">Student</div>
        <div class="fw-600">{{ $payment->student->name }}</div>
        <div style="font-size:.82rem;color:#64748b">{{ $payment->student->registration_no }}</div>
    </div>
    <div class="row g-3">
        <div class="col-6">
            <div style="font-size:.78rem;color:#94a3b8">Month</div>
            <div class="fw-600">{{ $payment->month }}</div>
        </div>
        <div class="col-6">
            <div style="font-size:.78rem;color:#94a3b8">Amount</div>
            <div class="fw-700 text-success fs-5">PKR {{ number_format($payment->amount) }}</div>
        </div>
        <div class="col-6">
            <div style="font-size:.78rem;color:#94a3b8">Payment Date</div>
            <div class="fw-600">{{ $payment->payment_date->format('d M Y') }}</div>
        </div>
        @if($payment->transaction_id)
        <div class="col-6">
            <div style="font-size:.78rem;color:#94a3b8">Transaction ID</div>
            <div><code style="font-size:.82rem">{{ $payment->transaction_id }}</code></div>
        </div>
        @endif
    </div>
    @if($payment->remarks)
    <div class="mt-3 pt-3 border-top">
        <div style="font-size:.78rem;color:#94a3b8">Remarks</div>
        <div style="font-size:.85rem">{{ $payment->remarks }}</div>
    </div>
    @endif
</div>
</div></div>
@endsection