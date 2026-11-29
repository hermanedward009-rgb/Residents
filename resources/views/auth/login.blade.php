@extends('layouts.auth-split')
@section('title', 'Sign in')
@section('content')
<h2 class="h3 fw-bold mb-1" style="color: var(--navy)">Welcome back</h2>
<p class="text-muted small mb-4">Sign in with your <strong>10-digit phone</strong> or admin email.</p>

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
        <label class="form-label fw-semibold" for="login">Phone or email</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-phone text-muted"></i></span>
            <input type="text" name="login" id="login" value="{{ old('login') }}" class="form-control border-start-0" placeholder="0712345678 or admin@blockl.local" required autofocus>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold" for="password">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
            <input type="password" name="password" id="password" class="form-control border-start-0" required autocomplete="current-password">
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

@if(config('app.debug'))
    <div class="alert alert-info small mt-3 mb-0">
        <strong>Admin:</strong> <code>admin@blockl.local</code> / <code>BlockL@Admin2026!</code>
    </div>
@endif
@endsection