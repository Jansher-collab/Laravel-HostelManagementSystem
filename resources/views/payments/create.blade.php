{{-- resources/views/payments/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Add Payment')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('payments.index') }}" class="text-decoration-none">Payments</a></li>
    <li class="breadcrumb-item active">Add</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Record Payment</div></div>
    <a href="{{ route('payments.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-lg-6">
<div class="card"><div class="card-body p-4">
<form method="POST" action="{{ route('payments.store') }}">
    @csrf
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label">Student <span class="text-danger">*</span></label>
            <select class="form-select @error('student_id') is-invalid @enderror" name="student_id">
                <option value="">Select Student</option>
                @foreach($students as $s)
                <option value="{{ $s->id }}" {{ old('student_id')==$s->id?'selected':'' }}>{{ $s->name }} — {{ $s->registration_no }}</option>
                @endforeach
            </select>
            @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Month <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('month') is-invalid @enderror"
                   name="month" value="{{ old('month') }}" placeholder="e.g. January 2024">
            @error('month')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Amount (PKR) <span class="text-danger">*</span></label>
            <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror"
                   name="amount" value="{{ old('amount') }}" placeholder="8000">
            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Payment Date <span class="text-danger">*</span></label>
            <input type="date" class="form-control @error('payment_date') is-invalid @enderror"
                   name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}">
            @error('payment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Status <span class="text-danger">*</span></label>
            <select class="form-select" name="payment_status">
                <option value="paid"    {{ old('payment_status','paid')==='paid'?'selected':'' }}>Paid</option>
                <option value="pending" {{ old('payment_status')==='pending'?'selected':'' }}>Pending</option>
                <option value="overdue" {{ old('payment_status')==='overdue'?'selected':'' }}>Overdue</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Transaction ID</label>
            <input type="text" class="form-control" name="transaction_id" value="{{ old('transaction_id') }}" placeholder="Optional">
        </div>
        <div class="col-12">
            <label class="form-label">Remarks</label>
            <textarea class="form-control" name="remarks" rows="2">{{ old('remarks') }}</textarea>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4 pt-3 border-top">
        <button type="submit" class="btn btn-primary px-4">Save Payment</button>
        <a href="{{ route('payments.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
</div></div>
</div></div>
@endsection