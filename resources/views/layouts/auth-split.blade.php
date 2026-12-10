<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — BLOCK L</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/css/portal.css?v=18" rel="stylesheet">
    <meta name="theme-color" content="#0f2744">
</head>
@php $decemberSeason = now()->month === 12; @endphp
<body class="auth-split-body{{ $decemberSeason ? ' portal-december' : '' }}">
@if($decemberSeason)
    <div class="portal-snowflakes portal-snowflakes--auth" aria-hidden="true">
        @foreach([5,15,28,42,58,72,88] as $i => $left)
            <span class="portal-snowflake portal-snowflake--{{ $i + 1 }}" style="left: {{ $left }}%;">❄</span>
        @endforeach
    </div>
@endif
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
                <div class="auth-mockup-art-frame" aria-hidden="true">
                    <div class="auth-house-slideshow" id="authHouseSlideshow">
                        <div class="auth-house-slide active" style="--slide:url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&amp;fit=crop&amp;w=1600&amp;q=85')"></div>
                        <div class="auth-house-slide" style="--slide:url('https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&amp;fit=crop&amp;w=1600&amp;q=85')"></div>
                        <div class="auth-house-slide" style="--slide:url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&amp;fit=crop&amp;w=1600&amp;q=85')"></div>
                        <div class="auth-house-slide" style="--slide:url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&amp;fit=crop&amp;w=1600&amp;q=85')"></div>
                    </div>
                    <div class="auth-mockup-art-shade"></div>
                    <div class="auth-mockup-art-caption">
                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle mb-2">Block L housing</span>
                        <p class="small mb-0 text-white-50">Homes, rooms &amp; community — your residents portal</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
    const slides = document.querySelectorAll('#authHouseSlideshow .auth-house-slide');
    if (slides.length < 2) {
        return;
    }
    let i = 0;
    setInterval(() => {
        slides[i].classList.remove('active');
        i = (i + 1) % slides.length;
        slides[i].classList.add('active');
    }, 6000);
})();
</script>
@stack('scripts')
</body>
</html>