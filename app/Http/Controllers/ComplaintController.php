<?php
// app/Http/Controllers/ComplaintController.php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $complaints = Complaint::with('student')
            ->when($request->search, fn($q) => $q->search($request->search))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest('complaint_date')
            ->paginate(10)
            ->withQueryString();

        return view('complaints.index', compact('complaints'));
    }

    public function create(): View
    {
        $students = Student::orderBy('name')->get();
        $types = ['Maintenance', 'Noise', 'Cleanliness', 'Water Supply', 'Electricity', 'Security', 'Food', 'Other'];
        return view('complaints.create', compact('students', 'types'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'student_id'     => 'required|exists:students,id',
            'complaint_type' => 'required|string|max:100',
            'description'    => 'required|string',
            'complaint_date' => 'required|date',
        ]);

        Complaint::create($request->all() + ['status' => 'pending']);

        return redirect()->route('complaints.index')
                         ->with('success', 'Complaint submitted successfully.');
    }

    public function show(Complaint $complaint): View
    {
        $complaint->load('student');
        return view('complaints.show', compact('complaint'));
    }

    public function edit(Complaint $complaint): View
    {
        $students = Student::orderBy('name')->get();
        $types = ['Maintenance', 'Noise', 'Cleanliness', 'Water Supply', 'Electricity', 'Security', 'Food', 'Other'];
        $complaint->load('student');
        return view('complaints.edit', compact('complaint', 'students', 'types'));
    }

    public function update(Request $request, Complaint $complaint): RedirectResponse
    {
        $request->validate([
            'status'          => 'required|in:pending,in_progress,resolved,rejected',
            'resolution_note' => 'nullable|string',
        ]);

        $data = $request->only('status', 'resolution_note', 'complaint_type', 'description');

        if ($request->status === 'resolved' && !$complaint->resolved_date) {
            $data['resolved_date'] = now()->toDateString();
        }

        $complaint->update($data);

        return redirect()->route('complaints.index')
                         ->with('success', 'Complaint updated.');
    }

    public function destroy(Complaint $complaint): RedirectResponse
    {
        $complaint->delete();
        return redirect()->route('complaints.index')->with('success', 'Complaint removed.');
    }
}