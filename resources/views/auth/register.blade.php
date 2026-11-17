@extends('layouts.guest')
@section('title', 'Register')
@section('content')
<h2 class="h4 fw-bold mb-1" style="color: var(--navy)">Join Block L</h2>
<p class="text-muted small mb-3">Up to <strong>2 members</strong> per room. You are registered by your <strong>full name</strong>, not room number.</p>
<form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label class="form-label">Full name</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required placeholder="Your legal / preferred name">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Phone number</label>
        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Your room (max 2 residents)</label>
        <select name="room_id" class="form-select" required>
            <option value="">Select room</option>
            @foreach($rooms as $room)
                @php
                    $names = $room->registeredMemberNames();
                    $open = $room->slotsRemaining();
                    $max = $room->max_occupants ?? 2;
                @endphp
                <option value="{{ $room->id }}" @selected(old('room_id') == $room->id) @disabled($open === 0)>
                    {{ $room->label }} — {{ $open }}/{{ $max }} slot{{ $max > 1 ? 's' : '' }} open
                    @if($names)
                        · Current: {{ $names }}
                    @endif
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
            <label class="form-label">Confirm</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Profile picture (optional)</label>
        <input type="file" name="profile_picture" class="form-control" accept="image/*">
    </div>
    <button type="submit" class="btn btn-navy w-100 py-2">Submit registration</button>
</form>
<p class="text-center mt-3 mb-0 small">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
@endsection