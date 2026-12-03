@extends('layouts.auth-split')
@section('title', 'Sign up')
@section('content')
<h1 class="auth-mockup-title mb-1">Sign up</h1>
<p class="auth-mockup-lead mb-4">Max <strong>2 members</strong> per room. Admin approves new residents.</p>
@if($errors->any())
    <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="auth-mockup-form">
    @csrf
    <div class="row g-2">
        <div class="col-sm-6 mb-3">
            <label class="form-label auth-mockup-label">First name</label>
            <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control auth-mockup-input" required>
        </div>
        <div class="col-sm-6 mb-3">
            <label class="form-label auth-mockup-label">Second name</label>
            <input type="text" name="second_name" value="{{ old('second_name') }}" class="form-control auth-mockup-input" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label auth-mockup-label">Email address</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control auth-mockup-input @error('email') is-invalid @enderror" placeholder="you@example.com" required autocomplete="email">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label auth-mockup-label">Phone (10 digits)</label>
        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control auth-mockup-input" pattern="\d{10}" maxlength="10" placeholder="0712345678" required>
    </div>
    <div class="mb-3">
        <label class="form-label auth-mockup-label">Room</label>
        <select name="room_id" class="form-select auth-mockup-input" required>
            <option value="">Select room</option>
            @foreach($rooms as $room)
                @php $open = $room->slotsRemaining(); @endphp
                <option value="{{ $room->id }}" @selected(old('room_id') == $room->id) @disabled($open === 0)>
                    {{ $room->label }} — {{ $open }} slot(s) open
                </option>
            @endforeach
        </select>
    </div>
    <div class="row g-2">
        <div class="col-sm-6 mb-3">
            <label class="form-label auth-mockup-label">Password</label>
            <input type="password" name="password" class="form-control auth-mockup-input" required>
        </div>
        <div class="col-sm-6 mb-3">
            <label class="form-label auth-mockup-label">Confirm password</label>
            <input type="password" name="password_confirmation" class="form-control auth-mockup-input" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label auth-mockup-label">Profile photo</label>
        <input type="file" name="profile_picture" class="form-control auth-mockup-input @error('profile_picture') is-invalid @enderror" accept="image/*" required>
        @error('profile_picture')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        <p class="form-text small mb-0">Any photo up to 20 MB — resized automatically.</p>
    </div>
    <button type="submit" class="btn auth-mockup-btn-primary w-100">Create account</button>
    <a href="{{ route('password.forgot') }}" class="btn auth-mockup-btn-secondary w-100 mt-2">Forgot password</a>
</form>
<p class="text-center small text-muted mt-4 mb-0">
    Already registered?
    <a href="{{ route('login') }}" class="fw-semibold">Sign in</a>
</p>
@endsection