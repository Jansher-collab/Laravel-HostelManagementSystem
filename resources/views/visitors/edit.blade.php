{{-- resources/views/visitors/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Visitor')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('visitors.index') }}" class="text-decoration-none">Visitors</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Edit Visitor Record</div></div>
    <a href="{{ route('visitors.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-lg-6">
<div class="card"><div class="card-body p-4">
<form method="POST" action="{{ route('visitors.update', $visitor) }}">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Visitor Name</label>
            <input type="text" class="form-control" name="visitor_name" value="{{ old('visitor_name',$visitor->visitor_name) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Relation</label>
            <select class="form-select" name="relation">
                @foreach(['Father','Mother','Sibling','Friend','Uncle','Aunt','Cousin','Other'] as $r)
                <option value="{{ $r }}" {{ old('relation',$visitor->relation)===$r?'selected':'' }}>{{ $r }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">CNIC</label>
            <input type="text" class="form-control" name="cnic" value="{{ old('cnic',$visitor->cnic) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input type="text" class="form-control" name="phone" value="{{ old('phone',$visitor->phone) }}">
        </div>
        <div class="col-12">
            <label class="form-label">Check Out</label>
            <input type="datetime-local" class="form-control" name="check_out"
                   value="{{ old('check_out', $visitor->check_out?->format('Y-m-d\TH:i')) }}">
        </div>
        <div class="col-12">
            <label class="form-label">Purpose</label>
            <textarea class="form-control" name="purpose" rows="2">{{ old('purpose',$visitor->purpose) }}</textarea>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4 pt-3 border-top">
        <button type="submit" class="btn btn-primary px-4">Update Record</button>
        <a href="{{ route('visitors.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
</div></div>
</div></div>
@endsection