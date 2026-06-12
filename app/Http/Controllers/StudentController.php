<?php
// app/Http/Controllers/StudentController.php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::with('activeAllocation.room.hostelBlock')
                        ->latest();

        if ($search = $request->get('search')) {
            $query->search($search);
        }

        $students = $query->paginate(10)->withQueryString();

        return view('students.index', compact('students'));
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(StudentRequest $request): RedirectResponse
    {
        Student::create($request->validated());

        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully.');
    }

    public function show(Student $student): View
    {
        $student->load([
            'activeAllocation.room.hostelBlock',
            'payments' => fn($q) => $q->latest()->take(5),
            'complaints' => fn($q) => $q->latest()->take(5),
            'visitors' => fn($q) => $q->latest()->take(5),
        ]);

        return view('students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    public function update(StudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return redirect()->route('students.index')
                         ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Student deleted successfully.');
    }
}