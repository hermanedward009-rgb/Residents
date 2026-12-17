@extends('layouts.auth-split')
@section('title', 'Sign in')
@section('content')
<h1 class="auth-mockup-title mb-1">Sign in</h1>
<p class="auth-mockup-lead mb-4">Use the email and password from your registration.</p>

@include('partials.pwa-install-panel')

@if(session('status'))
    <div class="alert alert-success small py-2">{{ session('status') }}</div>
@endif
@if(session('demo_password_hint'))
    <div class="alert alert-warning small py-2">
        <strong>Demo SMS (local only):</strong> temporary password is <code>{{ session('demo_password_hint') }}</code>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('login') }}" class="auth-mockup-form" autocomplete="on">
    @csrf
    <div class="mb-3">
        <label class="form-label auth-mockup-label" for="email">Email address</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control auth-mockup-input" placeholder="you@example.com" required autofocus autocomplete="username">
    </div>
    <div class="mb-3">
        <label class="form-label auth-mockup-label" for="password">Password</label>
        <div class="auth-mockup-password-wrap">
            <input type="password" name="password" id="password" class="form-control auth-mockup-input" required autocomplete="current-password">
            <button type="button" class="auth-mockup-eye" id="passwordToggle" aria-label="Show password" aria-pressed="false">
                <i class="bi bi-eye" id="passwordToggleIcon" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label small text-muted" for="remember">Remember me</label>
    </div>
    <button type="submit" class="btn auth-mockup-btn-primary w-100">Sign in</button>
    <a href="{{ route('password.forgot') }}" class="btn auth-mockup-btn-secondary w-100 mt-2">Forgot password</a>
</form>

<p class="text-center small text-muted mt-4 mb-0">
    New resident?
    <a href="{{ route('register') }}" class="fw-semibold">Create account</a>
</p>
@endsection

@push('scripts')
<script>
(() => {
    const input = document.getElementById('password');
    const toggle = document.getElementById('passwordToggle');
    const icon = document.getElementById('passwordToggleIcon');
    if (!input || !toggle || !icon) {
        return;
    }
    toggle.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        icon.classList.toggle('bi-eye', !show);
        icon.classList.toggle('bi-eye-slash', show);
    });
})();
</script>
@endpush