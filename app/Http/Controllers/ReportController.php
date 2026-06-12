<?php
// app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\HostelBlock;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index');
    }

    /**
     * Report 1: Hostel Occupancy Report
     */
    public function occupancy(): View
    {
        $blocks = HostelBlock::with('rooms')->get()->map(function ($block) {
            return [
                'block'           => $block,
                'total_rooms'     => $block->rooms->count(),
                'occupied_rooms'  => $block->rooms->where('status', 'full')->count(),
                'available_rooms' => $block->rooms->where('status', 'available')->count(),
                'maintenance'     => $block->rooms->where('status', 'maintenance')->count(),
                'total_beds'      => $block->rooms->sum('capacity'),
                'occupied_beds'   => $block->rooms->sum('occupied_beds'),
                'occupancy_rate'  => $block->rooms->sum('capacity') > 0
                    ? round(($block->rooms->sum('occupied_beds') / $block->rooms->sum('capacity')) * 100, 1)
                    : 0,
            ];
        });

        $summary = [
            'total_rooms'     => Room::count(),
            'available_rooms' => Room::where('status', 'available')->count(),
            'occupied_rooms'  => Room::where('status', 'full')->count(),
            'maintenance'     => Room::where('status', 'maintenance')->count(),
            'total_beds'      => Room::sum('capacity'),
            'occupied_beds'   => Room::sum('occupied_beds'),
        ];

        return view('reports.occupancy', compact('blocks', 'summary'));
    }

    /**
     * Report 2: Payment Summary Report
     */
    public function payments(Request $request): View
{
    $year = $request->get('year', date('Y'));

    $monthly = Payment::selectRaw('MONTH(payment_date) as month, SUM(amount) as total, payment_status, COUNT(*) as count')
        ->whereYear('payment_date', $year)
        ->groupBy(DB::raw('MONTH(payment_date)'), 'payment_status')
        ->get()
        ->groupBy('month');

    $summary = [
        'total_revenue'   => Payment::where('payment_status', 'paid')->sum('amount'),
        'pending_amount'  => Payment::where('payment_status', 'pending')->sum('amount'),
        'overdue_amount'  => Payment::where('payment_status', 'overdue')->sum('amount'),
        'total_records'   => Payment::count(),
        'paid_count'      => Payment::where('payment_status', 'paid')->count(),
        'pending_count'   => Payment::where('payment_status', 'pending')->count(),
        'overdue_count'   => Payment::where('payment_status', 'overdue')->count(),
    ];

    $years = Payment::selectRaw('YEAR(payment_date) as year')->distinct()->pluck('year');

    return view('reports.payments', compact('monthly', 'summary', 'year', 'years'));
}
    /**
     * Report 3: Complaint Report
     */
    public function complaints(): View
    {
        $byType = Complaint::selectRaw('complaint_type, COUNT(*) as total, status')
            ->groupBy('complaint_type', 'status')
            ->get()
            ->groupBy('complaint_type');

        $summary = [
            'total'       => Complaint::count(),
            'pending'     => Complaint::where('status', 'pending')->count(),
            'in_progress' => Complaint::where('status', 'in_progress')->count(),
            'resolved'    => Complaint::where('status', 'resolved')->count(),
            'rejected'    => Complaint::where('status', 'rejected')->count(),
        ];

        $avgResolutionDays = Complaint::whereNotNull('resolved_date')
            ->selectRaw('AVG(DATEDIFF(resolved_date, complaint_date)) as avg_days')
            ->value('avg_days');

        return view('reports.complaints', compact('byType', 'summary', 'avgResolutionDays'));
    }
}