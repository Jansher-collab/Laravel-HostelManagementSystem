{{-- resources/views/users/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit User')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}" class="text-decoration-none">Users</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="page-title">Edit User: {{ $user->name }}</div></div>
    <a href="{{ route('users.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row"><div class="col-lg-6">
<div class="card"><div class="card-body p-4">
<form method="POST" action="{{ route('users.update', $user) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name',$user->name) }}">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email',$user->email) }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Role</label>
        <select class="form-select" name="role">
            <option value="user"  {{ old('role',$user->role)==='user'?'selected':'' }}>Staff / User</option>
            <option value="admin" {{ old('role',$user->role)==='admin'?'selected':'' }}>Admin</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">New Password <span class="text-muted">(leave blank to keep current)</span></label>
        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-4">
        <label class="form-label">Confirm New Password</label>
        <input type="password" class="form-control" name="password_confirmation">
    </div>
    <div class="d-flex gap-2 pt-3 border-top">
        <button type="submit" class="btn btn-primary px-4">Update User</button>
        <a href="{{ route('users.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
</div></div>
</div></div>
@endsection