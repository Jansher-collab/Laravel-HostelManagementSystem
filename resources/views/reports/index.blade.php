{{-- resources/views/reports/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Reports')
@section('breadcrumb')
    <li class="breadcrumb-item active">Reports</li>
@endsection

@section('content')
<div class="mb-4">
    <div class="page-title">Reports & Analytics</div>
    <div class="page-subtitle">Generate and view hostel management reports</div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card h-100 p-4" style="border-left:4px solid #3b82f6">
            <div class="d-flex align-items-start gap-3">
                <div style="width:52px;height:52px;border-radius:12px;background:rgba(59,130,246,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="bi bi-building text-primary fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-700 mb-1">Occupancy Report</h5>
                    <p style="font-size:.85rem;color:#64748b;margin-bottom:16px">View total rooms, occupied/available beds per block with occupancy rates.</p>
                    <a href="{{ route('reports.occupancy') }}" class="btn btn-primary btn-sm">
                        Generate Report <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 p-4" style="border-left:4px solid #10b981">
            <div class="d-flex align-items-start gap-3">
                <div style="width:52px;height:52px;border-radius:12px;background:rgba(16,185,129,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="bi bi-credit-card text-success fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-700 mb-1">Payment Summary</h5>
                    <p style="font-size:.85rem;color:#64748b;margin-bottom:16px">Monthly revenue breakdown, pending and overdue payment analysis.</p>
                    <a href="{{ route('reports.payments') }}" class="btn btn-success btn-sm">
                        Generate Report <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 p-4" style="border-left:4px solid #f59e0b">
            <div class="d-flex align-items-start gap-3">
                <div style="width:52px;height:52px;border-radius:12px;background:rgba(245,158,11,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="bi bi-chat-square-dots text-warning fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-700 mb-1">Complaint Report</h5>
                    <p style="font-size:.85rem;color:#64748b;margin-bottom:16px">Pending vs resolved complaints, resolution time, and type breakdown.</p>
                    <a href="{{ route('reports.complaints') }}" class="btn btn-warning btn-sm">
                        Generate Report <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection