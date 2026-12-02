@extends('layouts.auth-split')
@section('title', 'Register')
@section('content')
<h2 class="h3 fw-bold mb-1" style="color: var(--navy)">Join Block L</h2>
<p class="text-muted small mb-4">Max <strong>2 members</strong> per room. Profile photo required. Admin must approve you.</p>
@if($errors->any())
    <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-2">
        <div class="col-md-6 mb-3">
            <label class="form-label">First name</label>
            <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Second name</label>
            <input type="text" name="second_name" value="{{ old('second_name') }}" class="form-control" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com" required autocomplete="email">
        <div class="form-text">You will use this email and your password to sign in.</div>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Phone (10 digits)</label>
        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" pattern="\d{10}" maxlength="10" placeholder="0712345678" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Room</label>
        <select name="room_id" class="form-select" required>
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
        <div class="col-md-6 mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Confirm password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Your photo <span class="text-danger">*</span></label>
        <input type="file" name="profile_picture" class="form-control @error('profile_picture') is-invalid @enderror" accept="image/jpeg,image/png,image/gif,image/webp" required>
        @error('profile_picture')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        <p class="form-text mb-0">JPG, PNG, GIF, or WebP, up to 5 MB.</p>
    </div>
    <button type="submit" class="btn btn-navy w-100 py-2">Submit registration</button>
</form>
<p class="text-center mt-3 mb-0 small"><a href="{{ route('login') }}">Already registered? Sign in</a></p>
@endsection