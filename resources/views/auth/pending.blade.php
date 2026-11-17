@extends('layouts.guest')
@section('title', 'Awaiting approval')
@section('content')
<div class="text-center py-2">
    <i class="bi bi-hourglass-split display-4 text-warning"></i>
    <h2 class="h5 fw-bold mt-3" style="color: var(--navy)">Registration received</h2>
    <p class="text-muted mb-2">Your registration has been received. Please wait for the Block L administrator to approve your account.</p>
    @auth
        <p class="small fw-semibold resident-name mb-3">Signed in as {{ auth()->user()->displayName() }}</p>
    @endauth
    @if(session('registered'))
        <div class="alert alert-success small text-start">You can sign in again anytime with your email while you wait.</div>
    @endif
    @auth
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-secondary">Sign out</button></form>
    @else
        <a href="{{ route('login') }}" class="btn btn-navy">Return to sign in</a>
    @endauth
</div>
@endsection