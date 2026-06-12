<?php
// app/Http/Controllers/PaymentController.php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::with('student')
            ->when($request->search, fn($q) => $q->search($request->search))
            ->when($request->status, fn($q) => $q->where('payment_status', $request->status))
            ->latest('payment_date')
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total'   => Payment::sum('amount'),
            'paid'    => Payment::where('payment_status', 'paid')->sum('amount'),
            'pending' => Payment::where('payment_status', 'pending')->sum('amount'),
            'overdue' => Payment::where('payment_status', 'overdue')->sum('amount'),
        ];

        return view('payments.index', compact('payments', 'summary'));
    }

    public function create(): View
    {
        $students = Student::orderBy('name')->get();
        return view('payments.create', compact('students'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'student_id'     => 'required|exists:students,id',
            'amount'         => 'required|numeric|min:0',
            'month'          => 'required|string|max:50',
            'payment_date'   => 'required|date',
            'payment_status' => 'required|in:paid,pending,overdue',
            'transaction_id' => 'nullable|string|max:100',
            'remarks'        => 'nullable|string',
        ]);

        Payment::create($request->all());

        return redirect()->route('payments.index')
                         ->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment): View
    {
        $payment->load('student');
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment): View
    {
        $students = Student::orderBy('name')->get();
        $payment->load('student');
        return view('payments.edit', compact('payment', 'students'));
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $request->validate([
            'amount'         => 'required|numeric|min:0',
            'month'          => 'required|string|max:50',
            'payment_date'   => 'required|date',
            'payment_status' => 'required|in:paid,pending,overdue',
        ]);

        $payment->update($request->all());

        return redirect()->route('payments.index')
                         ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted.');
    }
}