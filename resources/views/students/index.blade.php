{{-- resources/views/students/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Students')
@section('breadcrumb')
    <li class="breadcrumb-item active">Students</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Students</div>
        <div class="page-subtitle">Manage all registered hostel students</div>
    </div>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('students.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> Add Student
    </a>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="d-flex gap-2 align-items-center">
            <div class="input-group" style="max-width:320px">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" name="search"
                       placeholder="Search name, reg no, CNIC..." value="{{ request('search') }}">
            </div>
            <button class="btn btn-primary">Search</button>
            @if(request('search'))
                <a href="{{ route('students.index') }}" class="btn btn-light">Clear</a>
            @endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="studentsTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Reg. No</th>
                        <th>Department</th>
                        <th>Gender</th>
                        <th>Room</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td class="text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.8rem;flex-shrink:0">
                                    {{ substr($student->name,0,1) }}
                                </div>
                                <div>
                                    <div class="fw-600">{{ $student->name }}</div>
                                    <div style="font-size:.75rem;color:#94a3b8">{{ $student->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td><code style="font-size:.8rem;background:#f1f5f9;padding:2px 6px;border-radius:4px">{{ $student->registration_no }}</code></td>
                        <td>{{ $student->department }}</td>
                        <td>
                            <span class="badge bg-{{ $student->gender === 'male' ? 'primary' : ($student->gender === 'female' ? 'danger' : 'secondary') }} bg-opacity-10 text-{{ $student->gender === 'male' ? 'primary' : ($student->gender === 'female' ? 'danger' : 'secondary') }}">
                                {{ ucfirst($student->gender) }}
                            </span>
                        </td>
                        <td>
                            @if($student->activeAllocation)
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    {{ $student->activeAllocation->room->hostelBlock->block_name }} - {{ $student->activeAllocation->room->room_number }}
                                </span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">Not allocated</span>
                            @endif
                        </td>
                        <td style="font-size:.8rem;color:#64748b">{{ $student->admission_date->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>
                                @if(auth()->user()->isAdmin())
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('students.destroy', $student) }}" class="d-inline"
                                      onsubmit="return confirm('Delete this student? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-1 d-block mb-2 opacity-25"></i>
                        No students found
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($students->hasPages())
    <div class="card-footer bg-transparent border-top">
        <div class="d-flex justify-content-between align-items-center">
            <div style="font-size:.8rem;color:#64748b">
                Showing {{ $students->firstItem() }}–{{ $students->lastItem() }} of {{ $students->total() }} students
            </div>
            {{ $students->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>
@endsection