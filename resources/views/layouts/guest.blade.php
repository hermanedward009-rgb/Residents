<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — BLOCK L RESIDENTS PORTAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/portal.css') }}?v=12" rel="stylesheet">
</head>
<body class="auth-wrapper d-flex align-items-center justify-content-center p-3">
    <div class="w-100 position-relative" style="max-width: 480px; z-index: 1;">
        <div class="text-center text-white mb-4">
            <div class="auth-hero-badge mb-3 mx-auto">
                <i class="bi bi-stars"></i> Modern community portal
            </div>
            <i class="bi bi-buildings display-4 text-success auth-hero-icon"></i>
            <h1 class="h3 fw-bold mt-2 text-shadow-sm">BLOCK L RESIDENTS PORTAL</h1>
            <p class="text-white-50 small mb-0">Ten rooms · One community · Built for Block L</p>
        </div>
        <div class="card auth-card p-4 portal-content">
            @yield('content')
        </div>
        <p class="text-center text-white-50 small mt-3 mb-0">@yield('footer')</p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>