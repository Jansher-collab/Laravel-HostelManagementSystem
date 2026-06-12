{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hostel Management') — HMS</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    {{-- DataTables --}}
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #0f172a;
            --sidebar-text: #94a3b8;
            --sidebar-active: #3b82f6;
            --sidebar-hover: #1e293b;
            --topbar-height: 64px;
            --primary: #3b82f6;
            --primary-dark: #1d4ed8;
        }

        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background: #f1f5f9;
            color: #1e293b;
            overflow-x: hidden;
        }

        /* ── Sidebar ── */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: transform .3s ease;
            overflow-y: auto;
        }

        #sidebar .brand {
            padding: 20px 24px;
            border-bottom: 1px solid #1e293b;
        }

        #sidebar .brand h5 {
            color: #f8fafc;
            font-weight: 700;
            margin: 0;
            font-size: 1rem;
            letter-spacing: 0.5px;
        }

        #sidebar .brand small {
            color: #475569;
            font-size: .75rem;
        }

        #sidebar .nav-section {
            padding: 16px 16px 4px;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #475569;
        }

        #sidebar .nav-link {
            color: var(--sidebar-text);
            padding: 9px 16px;
            border-radius: 8px;
            margin: 1px 8px;
            font-size: .875rem;
            font-weight: 500;
            transition: all .2s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #sidebar .nav-link i { font-size: 1.1rem; width: 20px; }

        #sidebar .nav-link:hover {
            background: var(--sidebar-hover);
            color: #f8fafc;
        }

        #sidebar .nav-link.active {
            background: rgba(59, 130, 246, .15);
            color: var(--sidebar-active);
        }

        #sidebar .nav-link.active i { color: var(--sidebar-active); }

        /* ── Topbar ── */
        #topbar {
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            margin-left: var(--sidebar-width);
            position: sticky;
            top: 0;
            z-index: 999;
            display: flex;
            align-items: center;
            padding: 0 24px;
            justify-content: space-between;
        }

        /* ── Content ── */
        #main-content {
            margin-left: var(--sidebar-width);
            padding: 28px;
            min-height: calc(100vh - var(--topbar-height));
        }

        /* ── Cards ── */
        .stat-card {
            border: none;
            border-radius: 16px;
            padding: 20px 24px;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.08); }
        .stat-card .icon-wrap {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }
        .stat-card .value { font-size: 2rem; font-weight: 700; line-height: 1; }
        .stat-card .label { font-size: .8rem; font-weight: 500; opacity: .75; margin-top: 4px; }

        /* ── Tables ── */
        .card { border: none; border-radius: 16px; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
        .card-header { background: transparent; border-bottom: 1px solid #f1f5f9; padding: 18px 20px 14px; }
        .table th { font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: #64748b; border-top: none; }
        .table td { font-size: .875rem; vertical-align: middle; }
        .table-hover tbody tr:hover { background: #f8fafc; }

        /* ── Badges ── */
        .badge { font-weight: 600; font-size: .72rem; padding: 4px 10px; border-radius: 20px; }

        /* ── Page title ── */
        .page-title { font-size: 1.4rem; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
        .page-subtitle { font-size: .85rem; color: #64748b; }

        /* ── Buttons ── */
        .btn { border-radius: 8px; font-weight: 600; font-size: .875rem; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }

        /* ── Forms ── */
        .form-control, .form-select { border-radius: 8px; border-color: #e2e8f0; font-size: .875rem; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(59,130,246,.1); }
        .form-label { font-size: .825rem; font-weight: 600; color: #374151; margin-bottom: 6px; }

        /* ── Alerts ── */
        .alert { border: none; border-radius: 12px; font-size: .875rem; }
        .alert-success { background: #f0fdf4; color: #166534; }
        .alert-danger { background: #fef2f2; color: #991b1b; }

        /* ── Mobile ── */
        @media (max-width: 991px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #topbar, #main-content { margin-left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ── SIDEBAR ── --}}
<nav id="sidebar">
    <div class="brand">
        <div class="d-flex align-items-center gap-2 mb-1">
            <div style="width:32px;height:32px;background:linear-gradient(135deg,#3b82f6,#8b5cf6);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-building text-white" style="font-size:.9rem"></i>
            </div>
            <h5 class="mb-0">HMS Portal</h5>
        </div>
        <small>Hostel Management System</small>
    </div>

    <div class="pt-2">
        <span class="nav-section">Main</span>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>

        <span class="nav-section">Academic</span>
        <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Students
        </a>
        <a href="{{ route('blocks.index') }}" class="nav-link {{ request()->routeIs('blocks.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Hostel Blocks
        </a>
        <a href="{{ route('rooms.index') }}" class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}">
            <i class="bi bi-door-open"></i> Rooms
        </a>
        <a href="{{ route('allocations.index') }}" class="nav-link {{ request()->routeIs('allocations.*') ? 'active' : '' }}">
            <i class="bi bi-person-check"></i> Room Allocations
        </a>

        <span class="nav-section">Operations</span>
        <a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
            <i class="bi bi-credit-card"></i> Payments
        </a>
        <a href="{{ route('complaints.index') }}" class="nav-link {{ request()->routeIs('complaints.*') ? 'active' : '' }}">
            <i class="bi bi-chat-square-dots"></i> Complaints
        </a>
        <a href="{{ route('visitors.index') }}" class="nav-link {{ request()->routeIs('visitors.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> Visitors
        </a>

        <span class="nav-section">Analytics</span>
        <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i> Reports
        </a>

        @if(auth()->user()->isAdmin())
        <span class="nav-section">Admin</span>
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-shield-person"></i> User Management
        </a>
        @endif
    </div>
</nav>

{{-- ── TOPBAR ── --}}
<div id="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-light d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div>
            <div class="fw-600 text-dark" style="font-size:.9rem">@yield('title', 'Dashboard')</div>
            <nav aria-label="breadcrumb" style="font-size:.78rem">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="badge bg-{{ auth()->user()->isAdmin() ? 'primary' : 'secondary' }} rounded-pill">
            {{ ucfirst(auth()->user()->role) }}
        </span>
        <div class="dropdown">
            <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.85rem;font-weight:700;">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius:12px;min-width:180px">
                <li><h6 class="dropdown-header">{{ auth()->user()->email }}</h6></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>

{{-- ── MAIN CONTENT ── --}}
<main id="main-content">
    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>

@stack('scripts')
</body>
</html>