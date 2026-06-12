{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Hostel Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body {
            min-height: 100vh;
            background: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(59,130,246,.25) 0%, transparent 70%);
            top: -100px; left: -100px;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(139,92,246,.2) 0%, transparent 70%);
            bottom: -100px; right: -50px;
            pointer-events: none;
        }
        .login-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 24px;
            padding: 48px 44px;
            width: 100%;
            max-width: 440px;
            position: relative;
            z-index: 1;
        }
        .form-control {
            background: #0f172a;
            border: 1px solid #334155;
            color: #f1f5f9;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: .875rem;
        }
        .form-control:focus {
            background: #0f172a;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,.2);
            color: #f1f5f9;
        }
        .form-control::placeholder { color: #475569; }
        .form-label { color: #94a3b8; font-size: .825rem; font-weight: 600; margin-bottom: 8px; }
        .btn-login {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border: none;
            border-radius: 10px;
            padding: 13px;
            font-size: .9rem;
            font-weight: 700;
            color: white;
            width: 100%;
            transition: opacity .2s;
        }
        .btn-login:hover { opacity: .9; color: white; }
        .demo-badge {
            background: rgba(59,130,246,.1);
            border: 1px solid rgba(59,130,246,.2);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: .8rem;
            color: #93c5fd;
        }
        .invalid-feedback { color: #f87171; font-size: .78rem; }
        .is-invalid { border-color: #ef4444 !important; }
    </style>
</head>
<body>
    <div class="login-card">
        {{-- Logo --}}
        <div class="text-center mb-4">
            <div style="width:60px;height:60px;background:linear-gradient(135deg,#3b82f6,#8b5cf6);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                <i class="bi bi-building text-white" style="font-size:1.6rem"></i>
            </div>
            <h4 style="color:#f8fafc;font-weight:800;margin-bottom:4px">HMS Portal</h4>
            <p style="color:#64748b;font-size:.875rem;margin:0">Hostel Management System</p>
        </div>

        {{-- Error --}}
        @if($errors->any())
        <div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.2);border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:.825rem;color:#f87171">
            <i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email', 'admin@hostel.edu') }}" autocomplete="email" autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="position-relative">
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                           name="password" id="passwordInput" value="password" autocomplete="current-password">
                    <button type="button" class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2"
                            style="background:transparent;border:none;color:#475569"
                            onclick="const i=document.getElementById('passwordInput');i.type=i.type==='password'?'text':'password'">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In to Portal
            </button>
        </form>

        {{-- Demo credentials --}}
        <div class="demo-badge">
            <div class="fw-700 mb-2" style="color:#93c5fd"><i class="bi bi-info-circle me-1"></i>Demo Credentials</div>
            <div class="d-flex justify-content-between">
                <span>Admin:</span>
                <span>admin@hostel.edu / password</span>
            </div>
            <div class="d-flex justify-content-between mt-1">
                <span>Staff:</span>
                <span>staff1@hostel.edu / password</span>
            </div>
        </div>
    </div>
</body>
</html>