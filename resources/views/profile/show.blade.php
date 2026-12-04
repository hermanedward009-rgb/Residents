@extends('layouts.app')
@section('page-title', 'My Profile')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-portal text-center p-4">
            <img src="{{ $user->avatarUrl() }}" class="rounded-circle mx-auto mb-3" width="120" height="120" alt="">
            <h2 class="h5 fw-bold resident-name">{{ $user->displayName() }}</h2>
            <p class="resident-meta mb-2">{{ $user->roomLabel() }}</p>
            <span class="badge {{ $user->approval_status === 'approved' ? 'status-verified' : 'status-pending' }}">{{ ucfirst($user->approval_status) }}</span>
            <p class="small text-muted mt-3 mb-0">Registered {{ $user->created_at->format('M j, Y') }}</p>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-portal p-4 mb-4">
            <h3 class="h6 fw-bold mb-3">Edit information</h3>
            <div class="mb-4 pb-4 border-bottom">
                <label class="form-label">Profile picture</label>
                @if($user->canUploadProfilePhoto())
                    <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="profile_picture" class="form-control @error('profile_picture') is-invalid @enderror" accept="image/*" required>
                        @error('profile_picture')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        <p class="form-text mb-2">
                            {{ $user->remainingProfilePhotoUploads() }} of {{ \App\Models\User::PROFILE_PHOTO_UPLOAD_LIMIT }} uploads remaining.
                            Photos are saved in the database and shown across the portal after each deploy.
                        </p>
                        <button type="submit" class="btn btn-outline-primary btn-sm">Upload photo</button>
                    </form>
                @else
                    <p class="text-muted small mb-0">You have used all {{ \App\Models\User::PROFILE_PHOTO_UPLOAD_LIMIT }} profile photo uploads. Contact the administrator if you need a change.</p>
                @endif
            </div>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Full name</label><input name="name" class="form-control" value="{{ $user->name }}" required></div>
                    <div class="col-md-6"><label class="form-label">Email</label><input name="email" type="email" class="form-control" value="{{ $user->email }}" required></div>
                    <div class="col-md-6"><label class="form-label">Phone (10 digits)</label><input name="phone" class="form-control" value="{{ $user->phone }}" pattern="\d{10}" maxlength="10" required></div>
                    <div class="col-12"><label class="form-label">Your status (visible to residents)</label><textarea name="status_note" class="form-control" rows="2" placeholder="e.g. At campus, back Friday…">{{ old('status_note', $user->status_note) }}</textarea></div>
                </div>
                <button class="btn btn-navy mt-3">Save changes</button>
            </form>
        </div>
        <div class="card card-portal p-4 mb-4">
            <h3 class="h6 fw-bold mb-2">Change password</h3>
            <p class="text-muted small mb-3">Use your current password to set a new one. Minimum 8 characters.</p>
            <form method="POST" action="{{ route('profile.password.update') }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label" for="current_password">Current password</label>
                        <input type="password" name="current_password" id="current_password" class="form-control" required autocomplete="current-password">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="new_password">New password</label>
                        <input type="password" name="password" id="new_password" class="form-control" required autocomplete="new-password">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password_confirmation">Confirm new password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required autocomplete="new-password">
                    </div>
                </div>
                <button type="submit" class="btn btn-outline-secondary mt-3">Update password</button>
            </form>
        </div>
        <div class="card card-portal p-4">
            <h3 class="h6 fw-bold mb-3">My cleaning days</h3>
            @if($mySchedules->isEmpty())
                <p class="text-muted mb-0">No cleaning days assigned to your room yet.</p>
            @else
                <ul class="list-group list-group-flush">
                    @foreach($mySchedules as $s)
                        <li class="list-group-item px-0">{{ $s->dayName() }} @if($s->notes)— {{ $s->notes }}@endif</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
<div class="card card-portal mt-4">
    <div class="card-header bg-white fw-bold">Block L cleaning timetable</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Day</th><th>Area</th><th>Responsible</th><th>Notes</th></tr></thead>
            <tbody>
                @foreach($schedules as $s)
                    <tr><td>{{ $s->dayName() }}</td><td>{{ $s->facilityLabel() }}</td><td class="resident-name">{{ $s->responsibleNames() }}</td><td>{{ $s->notes ?? '—' }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection