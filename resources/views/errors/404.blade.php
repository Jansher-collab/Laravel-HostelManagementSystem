{{-- resources/views/errors/404.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Page Not Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>* { font-family: 'Plus Jakarta Sans', sans-serif; } body { background:#f1f5f9; }</style>
</head>
<body>
<div class="min-vh-100 d-flex align-items-center justify-content-center">
    <div class="text-center p-5">
        <div style="font-size:6rem;font-weight:800;color:#e2e8f0;line-height:1">404</div>
        <div style="width:64px;height:64px;background:linear-gradient(135deg,#3b82f6,#8b5cf6);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px">
            <i class="bi bi-compass text-white" style="font-size:2rem"></i>
        </div>
        <h3 style="font-weight:700;color:#0f172a">Page Not Found</h3>
        <p style="color:#64748b;max-width:360px;margin:0 auto 24px">The page you're looking for doesn't exist or has been moved.</p>
        <a href="{{ url()->previous() }}" class="btn btn-primary me-2">Go Back</a>
        <a href="{{ route('dashboard') }}" class="btn btn-light">Dashboard</a>
    </div>
</div>
</body>
</html>