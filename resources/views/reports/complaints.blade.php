{{-- resources/views/reports/complaints.blade.php --}}
@extends('layouts.app')
@section('title', 'Complaint Report')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}" class="text-decoration-none">Reports</a></li>
    <li class="breadcrumb-item active">Complaints</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Complaint Report</div>
        <div class="page-subtitle">Generated on {{ now()->format('d F Y, h:i A') }}</div>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-light" onclick="window.print()"><i class="bi bi-printer me-1"></i> Print</button>
        <a href="{{ route('reports.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-2">
        <div class="card p-3 text-center">
            <div class="fw-700 text-primary" style="font-size:1.8rem">{{ $summary['total'] }}</div>
            <div style="font-size:.78rem;color:#64748b">Total</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 text-center">
            <div class="fw-700 text-warning" style="font-size:1.8rem">{{ $summary['pending'] }}</div>
            <div style="font-size:.78rem;color:#64748b">Pending</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 text-center">
            <div class="fw-700 text-info" style="font-size:1.8rem">{{ $summary['in_progress'] }}</div>
            <div style="font-size:.78rem;color:#64748b">In Progress</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 text-center">
            <div class="fw-700 text-success" style="font-size:1.8rem">{{ $summary['resolved'] }}</div>
            <div style="font-size:.78rem;color:#64748b">Resolved</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 text-center">
            <div class="fw-700 text-danger" style="font-size:1.8rem">{{ $summary['rejected'] }}</div>
            <div style="font-size:.78rem;color:#64748b">Rejected</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 text-center">
            <div class="fw-700 text-secondary" style="font-size:1.8rem">
                {{ $avgResolutionDays ? round($avgResolutionDays, 1) : '—' }}
            </div>
            <div style="font-size:.78rem;color:#64748b">Avg. Days to Resolve</div>
        </div>
    </div>
</div>

{{-- Resolution Rate --}}
@if($summary['total'] > 0)
@php $resolvedPct = round(($summary['resolved'] / $summary['total']) * 100); @endphp
<div class="card mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-700 mb-0">Resolution Rate</h6>
            <span class="fw-700 text-success fs-5">{{ $resolvedPct }}%</span>
        </div>
        <div class="progress" style="height:12px;border-radius:8px">
            <div class="progress-bar bg-success" style="width:{{ $resolvedPct }}%;border-radius:8px"></div>
        </div>
        <div class="d-flex justify-content-between mt-2" style="font-size:.78rem;color:#64748b">
            <span>{{ $summary['resolved'] }} resolved</span>
            <span>{{ $summary['total'] - $summary['resolved'] }} unresolved</span>
        </div>
    </div>
</div>
@endif

{{-- Breakdown by Type --}}
<div class="card">
    <div class="card-header"><h6 class="fw-700 mb-0">Breakdown by Complaint Type</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Complaint Type</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">Pending</th>
                    <th class="text-center">In Progress</th>
                    <th class="text-center">Resolved</th>
                    <th class="text-center">Rejected</th>
                </tr>
            </thead>
            <tbody>
                @forelse($byType as $type => $entries)
                @php
                    $total      = $entries->sum('total');
                    $pending    = $entries->where('status','pending')->first()?->total ?? 0;
                    $inProgress = $entries->where('status','in_progress')->first()?->total ?? 0;
                    $resolved   = $entries->where('status','resolved')->first()?->total ?? 0;
                    $rejected   = $entries->where('status','rejected')->first()?->total ?? 0;
                @endphp
                <tr>
                    <td class="fw-600">{{ $type }}</td>
                    <td class="text-center"><span class="badge bg-primary">{{ $total }}</span></td>
                    <td class="text-center"><span class="badge bg-warning text-dark">{{ $pending }}</span></td>
                    <td class="text-center"><span class="badge bg-info">{{ $inProgress }}</span></td>
                    <td class="text-center"><span class="badge bg-success">{{ $resolved }}</span></td>
                    <td class="text-center"><span class="badge bg-danger">{{ $rejected }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        No complaints data available.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection