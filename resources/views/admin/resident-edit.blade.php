@extends('layouts.app')
@section('page-title', 'Edit resident')
@section('content')
<div class="mb-3">
    <a href="{{ route('admin.registrations') }}" class="small fw-semibold"><i class="bi bi-arrow-left me-1"></i>Back to residents</a>
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-portal p-4 text-center">
            <img src="{{ $user->avatarUrl() }}" class="rounded-circle mx-auto mb-3" width="96" height="96" alt="">
            <h2 class="h5 fw-bold resident-name mb-1">{{ $user->name }}</h2>
            <p class="text-muted small mb-0">Member since {{ $user->created_at->format('M j, Y') }}</p>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card card-portal p-4 mb-4">
            <h3 class="h6 fw-bold mb-3">Account details</h3>
            <form method="POST" action="{{ route('admin.registrations.update', $user) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full name</label>
                        <input name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone (10 digits)</label>
                        <input name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" pattern="\d{10}" maxlength="10" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Room</label>
                        <select name="room_id" class="form-select" required>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}" @selected(old('room_id', $user->room_id) == $room->id)>{{ $room->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Approval status</label>
                        <select name="approval_status" class="form-select" required>
                            @foreach(['pending', 'approved', 'rejected', 'deactivated'] as $status)
                                <option value="{{ $status }}" @selected(old('approval_status', $user->approval_status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-navy mt-3">Save account</button>
            </form>
        </div>
        <div class="card card-portal p-4">
            <h3 class="h6 fw-bold mb-2">Set new password</h3>
            <p class="text-muted small mb-3">The resident will be notified. They can also change it themselves under Profile after signing in.</p>
            <form method="POST" action="{{ route('admin.registrations.password', $user) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">New password</label>
                        <input type="password" name="password" class="form-control" required autocomplete="new-password">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm password</label>
                        <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                    </div>
                </div>
                <button type="submit" class="btn btn-outline-secondary mt-3">Update password</button>
            </form>
        </div>
    </div>
</div>
@endsection