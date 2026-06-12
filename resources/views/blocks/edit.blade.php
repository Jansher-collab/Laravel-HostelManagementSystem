{{-- resources/views/blocks/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Block')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('blocks.index') }}" class="text-decoration-none">Blocks</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Edit Block: {{ $block->block_name }}</div></div>
    <a href="{{ route('blocks.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-lg-6">
<div class="card"><div class="card-body p-4">
<form method="POST" action="{{ route('blocks.update', $block) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Block Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('block_name') is-invalid @enderror"
               name="block_name" value="{{ old('block_name', $block->block_name) }}">
        @error('block_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-4">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" rows="3">{{ old('description', $block->description) }}</textarea>
    </div>
    <div class="d-flex gap-2 pt-3 border-top">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Update Block</button>
        <a href="{{ route('blocks.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
</div></div>
</div></div>
@endsection