@extends('layouts.guest')
@section('title', 'Resident sign in')
@section('content')
<div class="login-resident-header text-center mb-4">
    <div class="login-avatar-ring d-inline-flex align-items-center justify-content-center mb-3">
        <i class="bi bi-person-heart fs-2" style="color: var(--navy)"></i>
    </div>
    <h2 class="h4 fw-bold mb-1" style="color: var(--navy)">Room member sign in</h2>
    <p class="text-muted small mb-0">Sign in with your <strong>registered email</strong> and password — not your room number.</p>
</div>

@if(session('status'))
    <div class="alert alert-success small py-2">{{ session('status') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger small py-2 d-flex gap-2 align-items-start">
        <i class="bi bi-exclamation-circle-fill flex-shrink-0 mt-1"></i>
        <div>{{ $errors->first() }}</div>
    </div>
@endif

<form method="POST" action="{{ route('login') }}" class="login-resident-form" autocomplete="on">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-semibold" for="email">Email address</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control border-start-0" placeholder="you@example.com" required autofocus autocomplete="username">
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold" for="password">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
            <input type="password" name="password" id="password" class="form-control border-start-0" placeholder="Your password" required autocomplete="current-password">
        </div>
    </div>
    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label small" for="remember">Remember me on this device</label>
    </div>
    <button type="submit" class="btn btn-navy w-100 py-2 fw-semibold">
        <i class="bi bi-box-arrow-in-right me-1"></i> Sign in to portal
    </button>
</form>

<hr class="my-4 opacity-25">

<div class="text-center">
    <p class="small text-muted mb-2">New to Block L?</p>
    <a href="{{ route('register') }}" class="btn btn-outline-success w-100 fw-semibold">
        <i class="bi bi-person-plus me-1"></i> Register as a resident
    </a>
</div>

<p class="text-center text-muted small mt-4 mb-0">
    Block L administrator? Use your admin email on this same page.
</p>

@if(config('app.debug'))
    <div class="alert alert-info small mt-3 mb-0 text-start">
        <strong>Local setup help:</strong> Administrator account — <code>admin@blockl.local</code> / <code>BlockL@Admin2026!</code><br>
        After registering, you can sign in while <em>pending</em>; full access starts once admin approves you.
    </div>
@endif
@endsection