@extends('layouts.auth-split')
@section('title', 'Set new password')
@section('content')
<h1 class="auth-mockup-title mb-1">New password</h1>
<p class="auth-mockup-lead mb-4">Replace your temporary password before using the portal.</p>
@if(session('warning'))
    <div class="alert alert-warning small py-2">{{ session('warning') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ route('password.force.update') }}" class="auth-mockup-form">
    @csrf
    <div class="mb-3">
        <label class="form-label auth-mockup-label">New password</label>
        <input type="password" name="password" class="form-control auth-mockup-input" required>
    </div>
    <div class="mb-4">
        <label class="form-label auth-mockup-label">Confirm password</label>
        <input type="password" name="password_confirmation" class="form-control auth-mockup-input" required>
    </div>
    <button type="submit" class="btn auth-mockup-btn-primary w-100">Save and continue</button>
</form>
@endsection