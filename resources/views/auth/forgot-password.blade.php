@extends('layouts.auth-split')
@section('title', 'Forgot password')
@section('content')
<h1 class="auth-mockup-title mb-1">Forgot password</h1>
<p class="auth-mockup-lead mb-4">Enter the <strong>10-digit phone</strong> from your registration. We send a temporary password by SMS (demo: logged locally).</p>
@if($errors->any())
    <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ route('password.forgot.send') }}" class="auth-mockup-form">
    @csrf
    <div class="mb-4">
        <label class="form-label auth-mockup-label">Phone number</label>
        <input type="text" name="phone" class="form-control auth-mockup-input" pattern="\d{10}" maxlength="10" value="{{ old('phone') }}" required autofocus>
    </div>
    <button type="submit" class="btn auth-mockup-btn-primary w-100">Send temporary password</button>
    <a href="{{ route('login') }}" class="btn auth-mockup-btn-secondary w-100 mt-2">Back to sign in</a>
</form>
@endsection