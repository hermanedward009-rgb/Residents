<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — BLOCK L</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/css/portal.css?v=16" rel="stylesheet">
    <meta name="theme-color" content="#0f2744">
</head>
<body class="auth-split-body">
<div class="auth-mockup-shell">
    <div class="auth-mockup-card shadow-lg">
        <div class="row g-0 auth-mockup-row">
            <div class="col-lg-6 auth-mockup-form order-2 order-lg-1">
                <div class="auth-mockup-form-inner">
                    <p class="auth-mockup-kicker d-none d-sm-block"><i class="bi bi-buildings me-1"></i> Block L Residents</p>
                    @yield('content')
                </div>
            </div>
            <div class="col-lg-6 auth-mockup-art order-1 order-lg-2">
                <div class="auth-mockup-art-frame">
                    <img src="{{ asset('images/auth-portal-hero.jpg') }}" alt="" class="auth-mockup-art-img" width="640" height="800" loading="eager" decoding="async">
                    <div class="auth-mockup-art-caption d-none d-lg-flex">
                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle mb-2">Community portal</span>
                        <p class="small mb-0 text-white-50">Electricity · toilets · chat · announcements</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>