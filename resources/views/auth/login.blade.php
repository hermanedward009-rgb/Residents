@extends('layouts.auth-split')
@section('title', 'Sign in')
@section('content')
<h2 class="h3 fw-bold mb-1" style="color: var(--navy)">Welcome back</h2>
<p class="text-muted small mb-4">Sign in with the <strong>email</strong> and <strong>password</strong> you used when registering.</p>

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

<form method="POST" action="{{ route('login') }}" class="login-resident-form" autocomplete="on">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-semibold" for="email">Email</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control border-start-0" placeholder="you@example.com" required autofocus autocomplete="username">
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold" for="password">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
            <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0" required autocomplete="current-password">
            <button type="button" class="input-group-text bg-light border-start-0 password-toggle-btn" id="passwordToggle" aria-label="Show password" aria-pressed="false">
                <i class="bi bi-eye text-muted" id="passwordToggleIcon" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Remember me</label>
        </div>
        <a href="{{ route('password.forgot') }}" class="small fw-semibold">Forgot password?</a>
    </div>
    <button type="submit" class="btn btn-navy w-100 py-2 fw-semibold">Sign in</button>
</form>

<hr class="my-4 opacity-25">
<p class="text-center small text-muted mb-2">New resident?</p>
<a href="{{ route('register') }}" class="btn btn-outline-success w-100">Register — admin approval required</a>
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
