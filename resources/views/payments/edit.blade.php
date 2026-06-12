{{-- resources/views/payments/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Payment')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('payments.index') }}" class="text-decoration-none">Payments</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Edit Payment</div></div>
    <a href="{{ route('payments.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-lg-6">
<div class="card"><div class="card-body p-4">
<form method="POST" action="{{ route('payments.update', $payment) }}">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label">Student</label>
            <input type="text" class="form-control" value="{{ $payment->student->name }}" disabled>
            <input type="hidden" name="student_id" value="{{ $payment->student_id }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Month</label>
            <input type="text" class="form-control" name="month" value="{{ old('month',$payment->month) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Amount (PKR)</label>
            <input type="number" step="0.01" class="form-control" name="amount" value="{{ old('amount',$payment->amount) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Payment Date</label>
            <input type="date" class="form-control" name="payment_date" value="{{ old('payment_date',$payment->payment_date->format('Y-m-d')) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Status</label>
            <select class="form-select" name="payment_status">
                <option value="paid"    {{ old('payment_status',$payment->payment_status)==='paid'?'selected':'' }}>Paid</option>
                <option value="pending" {{ old('payment_status',$payment->payment_status)==='pending'?'selected':'' }}>Pending</option>
                <option value="overdue" {{ old('payment_status',$payment->payment_status)==='overdue'?'selected':'' }}>Overdue</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Transaction ID</label>
            <input type="text" class="form-control" name="transaction_id" value="{{ old('transaction_id',$payment->transaction_id) }}">
        </div>
        <div class="col-12">
            <label class="form-label">Remarks</label>
            <textarea class="form-control" name="remarks" rows="2">{{ old('remarks',$payment->remarks) }}</textarea>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4 pt-3 border-top">
        <button type="submit" class="btn btn-primary px-4">Update Payment</button>
        <a href="{{ route('payments.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
</div></div>
</div></div>
@endsection