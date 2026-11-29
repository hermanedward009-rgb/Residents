@extends('layouts.auth-split')
@section('title', 'Set new password')
@section('content')
<h2 class="h3 fw-bold mb-2" style="color: var(--navy)">Choose a new password</h2>
<p class="text-muted small mb-4">For your security, you must replace the temporary password before using the portal.</p>
@if(session('warning'))
    <div class="alert alert-warning small py-2">{{ session('warning') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ route('password.force.update') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">New password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-4">
        <label class="form-label">Confirm password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-navy w-100 py-2">Save and continue</button>
</form>
@endsection