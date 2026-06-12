{{-- resources/views/reports/occupancy.blade.php --}}
@extends('layouts.app')
@section('title', 'Occupancy Report')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}" class="text-decoration-none">Reports</a></li>
    <li class="breadcrumb-item active">Occupancy</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Hostel Occupancy Report</div>
        <div class="page-subtitle">Generated on {{ now()->format('d F Y, h:i A') }}</div>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-light" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
        <a href="{{ route('reports.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <div class="fw-700 text-primary" style="font-size:2rem">{{ $summary['total_rooms'] }}</div>
            <div style="font-size:.8rem;color:#64748b">Total Rooms</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <div class="fw-700 text-success" style="font-size:2rem">{{ $summary['available_rooms'] }}</div>
            <div style="font-size:.8rem;color:#64748b">Available</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <div class="fw-700 text-danger" style="font-size:2rem">{{ $summary['occupied_rooms'] }}</div>
            <div style="font-size:.8rem;color:#64748b">Full Rooms</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <div class="fw-700 text-warning" style="font-size:2rem">{{ $summary['maintenance'] }}</div>
            <div style="font-size:.8rem;color:#64748b">Maintenance</div>
        </div>
    </div>
</div>

{{-- Overall occupancy bar --}}
@php
    $overallOcc = $summary['total_beds'] > 0
        ? round(($summary['occupied_beds'] / $summary['total_beds']) * 100, 1)
        : 0;
@endphp
<div class="card mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-700 mb-0">Overall Occupancy Rate</h6>
            <span class="fw-700 text-primary fs-5">{{ $overallOcc }}%</span>
        </div>
        <div class="progress" style="height:12px;border-radius:8px">
            <div class="progress-bar bg-primary" style="width:{{ $overallOcc }}%;border-radius:8px" role="progressbar"></div>
        </div>
        <div class="d-flex justify-content-between mt-2" style="font-size:.78rem;color:#64748b">
            <span>{{ $summary['occupied_beds'] }} beds occupied</span>
            <span>{{ $summary['total_beds'] - $summary['occupied_beds'] }} beds available</span>
            <span>{{ $summary['total_beds'] }} total beds</span>
        </div>
    </div>
</div>

{{-- Per-block table --}}
<div class="card">
    <div class="card-header"><h6 class="fw-700 mb-0">Block-wise Breakdown</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Block Name</th>
                    <th class="text-center">Total Rooms</th>
                    <th class="text-center">Available</th>
                    <th class="text-center">Full</th>
                    <th class="text-center">Maintenance</th>
                    <th class="text-center">Total Beds</th>
                    <th class="text-center">Occupied</th>
                    <th>Occupancy Rate</th>
                </tr>
            </thead>
            <tbody>
                @foreach($blocks as $row)
                <tr>
                    <td class="fw-600">{{ $row['block']->block_name }}</td>
                    <td class="text-center">{{ $row['total_rooms'] }}</td>
                    <td class="text-center"><span class="badge bg-success">{{ $row['available_rooms'] }}</span></td>
                    <td class="text-center"><span class="badge bg-danger">{{ $row['occupied_rooms'] }}</span></td>
                    <td class="text-center"><span class="badge bg-warning text-dark">{{ $row['maintenance'] }}</span></td>
                    <td class="text-center">{{ $row['total_beds'] }}</td>
                    <td class="text-center">{{ $row['occupied_beds'] }}</td>
                    <td style="min-width:150px">
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:6px;border-radius:4px">
                                <div class="progress-bar bg-{{ $row['occupancy_rate'] > 80 ? 'danger' : ($row['occupancy_rate'] > 50 ? 'warning' : 'success') }}"
                                     style="width:{{ $row['occupancy_rate'] }}%" role="progressbar"></div>
                            </div>
                            <span style="font-size:.78rem;font-weight:600;min-width:40px">{{ $row['occupancy_rate'] }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection