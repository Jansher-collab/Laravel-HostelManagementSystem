<?php
// app/Http/Controllers/VisitorController.php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VisitorController extends Controller
{
    public function index(Request $request): View
    {
        $visitors = Visitor::with('student')
            ->when($request->search, function ($q) use ($request) {
                $q->where('visitor_name', 'like', "%{$request->search}%")
                  ->orWhere('cnic', 'like', "%{$request->search}%")
                  ->orWhereHas('student', fn($s) => $s->where('name', 'like', "%{$request->search}%"));
            })
            ->latest('visit_date')
            ->paginate(10)
            ->withQueryString();

        return view('visitors.index', compact('visitors'));
    }

    public function create(): View
    {
        $students = Student::orderBy('name')->get();
        return view('visitors.create', compact('students'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'student_id'   => 'required|exists:students,id',
            'visitor_name' => 'required|string|max:255',
            'cnic'         => 'required|string|max:15',
            'phone'        => 'required|string|max:15',
            'relation'     => 'nullable|string|max:50',
            'visit_date'   => 'required|date',
            'check_in'     => 'required|date',
            'check_out'    => 'nullable|date|after:check_in',
            'purpose'      => 'nullable|string',
        ]);

        Visitor::create($request->all());

        return redirect()->route('visitors.index')
                         ->with('success', 'Visitor logged successfully.');
    }

    public function show(Visitor $visitor): View
    {
        $visitor->load('student');
        return view('visitors.show', compact('visitor'));
    }

    public function edit(Visitor $visitor): View
    {
        $students = Student::orderBy('name')->get();
        $visitor->load('student');
        return view('visitors.edit', compact('visitor', 'students'));
    }

    public function update(Request $request, Visitor $visitor): RedirectResponse
    {
        $request->validate([
            'check_out' => 'nullable|date|after:' . $visitor->check_in->toDateTimeString(),
            'purpose'   => 'nullable|string',
        ]);

        $visitor->update($request->only('check_out', 'purpose', 'visitor_name', 'cnic', 'phone', 'relation'));

        return redirect()->route('visitors.index')
                         ->with('success', 'Visitor record updated.');
    }

    public function destroy(Visitor $visitor): RedirectResponse
    {
        $visitor->delete();
        return redirect()->route('visitors.index')->with('success', 'Visitor record deleted.');
    }

    public function checkout(Visitor $visitor): RedirectResponse
    {
        $visitor->update(['check_out' => now()]);
        return redirect()->route('visitors.index')->with('success', 'Visitor checked out.');
    }
}