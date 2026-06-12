{{-- resources/views/students/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Add Student')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('students.index') }}" class="text-decoration-none">Students</a></li>
    <li class="breadcrumb-item active">Add New</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Add New Student</div>
        <div class="page-subtitle">Register a new student to the hostel</div>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-700">Student Information</h6></div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('students.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   name="name" value="{{ old('name') }}" placeholder="Muhammad Ali Khan">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Registration No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('registration_no') is-invalid @enderror"
                                   name="registration_no" value="{{ old('registration_no') }}" placeholder="STU-2024-0001">
                            @error('registration_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CNIC <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('cnic') is-invalid @enderror"
                                   name="cnic" value="{{ old('cnic') }}" placeholder="42201-1234567-1">
                            @error('cnic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gender <span class="text-danger">*</span></label>
                            <select class="form-select @error('gender') is-invalid @enderror" name="gender">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}" placeholder="student@university.edu">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                   name="phone" value="{{ old('phone') }}" placeholder="03001234567">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Department <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('department') is-invalid @enderror"
                                   name="department" value="{{ old('department') }}" placeholder="Computer Science">
                            @error('department')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Admission Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('admission_date') is-invalid @enderror"
                                   name="admission_date" value="{{ old('admission_date') }}">
                            @error('admission_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('address') is-invalid @enderror"
                                      name="address" rows="3" placeholder="Complete mailing address">{{ old('address') }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i> Save Student
                        </button>
                        <a href="{{ route('students.index') }}" class="btn btn-light px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-700">Tips</h6></div>
            <div class="card-body">
                <ul class="list-unstyled mb-0" style="font-size:.85rem;color:#64748b">
                    <li class="mb-2"><i class="bi bi-info-circle text-primary me-2"></i>Registration No must be unique</li>
                    <li class="mb-2"><i class="bi bi-info-circle text-primary me-2"></i>CNIC format: 42201-1234567-1</li>
                    <li class="mb-2"><i class="bi bi-info-circle text-primary me-2"></i>Room allocation is done separately</li>
                    <li><i class="bi bi-info-circle text-primary me-2"></i>All fields marked * are required</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection