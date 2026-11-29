@extends('layouts.auth-split')
@section('title', 'Forgot password')
@section('content')
<h2 class="h3 fw-bold mb-1" style="color: var(--navy)">Recover password</h2>
<p class="text-muted small mb-4">Enter the <strong>10-digit phone</strong> you used when registering. A temporary password will be sent by SMS (demo: logged locally).</p>
@if($errors->any())
    <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ route('password.forgot.send') }}">
    @csrf
    <div class="mb-4">
        <label class="form-label">Phone number</label>
        <input type="text" name="phone" class="form-control" pattern="\d{10}" maxlength="10" value="{{ old('phone') }}" required autofocus>
    </div>
    <button type="submit" class="btn btn-navy w-100 py-2">Send temporary password</button>
</form>
<p class="text-center mt-3 mb-0 small"><a href="{{ route('login') }}">Back to sign in</a></p>
@endsection