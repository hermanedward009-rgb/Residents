<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — BLOCK L</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/portal.css') }}?v=12" rel="stylesheet">
    <meta name="theme-color" content="#0f2744">
</head>
<body class="auth-split-body">
<div class="auth-split-shell container-fluid g-0">
    <div class="row g-0 min-vh-100">
        <div class="col-lg-6 auth-split-visual d-none d-lg-flex">
            <div class="auth-slideshow w-100" id="blockLSlideshow">
                <div class="slide active" style="background-image:url('https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=1200&q=80')"></div>
                <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1200&q=80')"></div>
                <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1502673530728-f79b4e9d9488?w=1200&q=80')"></div>
                <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=1200&q=80')"></div>
            </div>
            <div class="auth-visual-overlay p-5 text-white">
                <span class="badge bg-success mb-3"><i class="bi bi-shield-check me-1"></i> Secure community portal</span>
                <h1 class="display-6 fw-bold lh-sm">Ten rooms. Two toilets. One professional hub.</h1>
                <p class="lead opacity-90 mb-0">Electricity, toilet schedules, announcements, and real-time chat — built for Block L residents.</p>
            </div>
            <div class="auth-slide-dots" id="authSlideDots" aria-hidden="true"></div>
        </div>
        <div class="col-lg-6 d-flex align-items-center justify-content-center auth-split-form-wrap p-4 p-lg-5">
            <div class="w-100 auth-split-card">
                <div class="text-center mb-3 d-none d-lg-block">
                    <span class="auth-brand-mark"><i class="bi bi-buildings"></i></span>
                    <p class="small text-muted mb-0 mt-2 fw-semibold text-uppercase" style="letter-spacing:.12em;font-size:.65rem">BLOCK L RESIDENTS PORTAL</p>
                </div>
                <div class="text-center mb-4 d-lg-none">
                    <span class="auth-brand-mark"><i class="bi bi-buildings"></i></span>
                    <h2 class="h5 fw-bold mt-2" style="color:var(--navy)">BLOCK L PORTAL</h2>
                </div>
                <div class="auth-form-panel">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  const slides = document.querySelectorAll('#blockLSlideshow .slide');
  const dotsHost = document.getElementById('authSlideDots');
  if (!slides.length) return;
  let i = 0;
  if (dotsHost) {
    slides.forEach((_, idx) => {
      const dot = document.createElement('span');
      if (idx === 0) dot.classList.add('active');
      dotsHost.appendChild(dot);
    });
  }
  const syncDots = () => {
    dotsHost?.querySelectorAll('span').forEach((d, idx) => d.classList.toggle('active', idx === i));
  };
  setInterval(() => {
    slides[i].classList.remove('active');
    i = (i + 1) % slides.length;
    slides[i].classList.add('active');
    syncDots();
  }, 5500);
})();
</script>
@stack('scripts')
</body>
</html>