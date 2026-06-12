<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomAllocation;
use App\Models\Student;
use App\Models\Visitor;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_students'    => Student::count(),
            'total_rooms'       => Room::count(),
            'available_rooms'   => Room::where('status', 'available')->count(),
            'occupied_rooms'    => Room::where('status', 'full')->count(),
            'maintenance_rooms' => Room::where('status', 'maintenance')->count(),
            'total_payments'    => Payment::where('payment_status', 'paid')->sum('amount'),
            'pending_payments'  => Payment::where('payment_status', 'pending')->count(),
            'total_complaints'  => Complaint::count(),
            'pending_complaints' => Complaint::where('status', 'pending')->count(),
            'total_visitors'    => Visitor::whereDate('visit_date', today())->count(),
            'active_allocations' => RoomAllocation::where('status', 'active')->count(),
        ];

        $recentStudents = Student::latest()->take(5)->get();
        $recentComplaints = Complaint::with('student')->where('status', 'pending')->latest()->take(5)->get();
        $recentPayments = Payment::with('student')->latest('payment_date')->take(5)->get();

        // Monthly revenue chart data (last 6 months)
        $monthlyRevenue = Payment::where('payment_status', 'paid')
    ->where('payment_date', '>=', now()->subMonths(6))
    ->selectRaw('MONTH(payment_date) as month, YEAR(payment_date) as year, SUM(amount) as total')
    ->groupBy(DB::raw('YEAR(payment_date)'), DB::raw('MONTH(payment_date)'))
    ->orderBy(DB::raw('YEAR(payment_date)'))
    ->orderBy(DB::raw('MONTH(payment_date)'))
    ->get();

        return view('dashboard.index', compact('stats', 'recentStudents', 'recentComplaints', 'recentPayments', 'monthlyRevenue'));
    }
}