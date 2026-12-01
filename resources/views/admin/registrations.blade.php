@extends('layouts.app')
@section('page-title', 'Manage residents')
@section('content')
<p class="text-muted mb-3">Each room holds a <strong>maximum of 2 members</strong>. Residents are identified by <strong>name</strong> below.</p>
@php $rooms = \App\Models\Room::with(['users' => fn ($q) => $q->where('role', 'resident')])->orderBy('number')->get(); @endphp
<div class="row g-2 mb-4">
    @foreach($rooms as $room)
        <div class="col-md-6 col-lg-4">
            <div class="card card-portal p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold" style="color:var(--navy)">{{ $room->label }}</span>
                    <span class="room-slot-badge">{{ $room->slotsRemaining() }}/{{ $room->max_occupants ?? 2 }} open</span>
                </div>
                <div class="small text-muted">
                    @php $names = $room->registeredMemberNames(); @endphp
                    @if($names)
                        <span class="resident-name text-dark">{{ $names }}</span>
                    @else
                        <em>No members yet</em>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="table-responsive card card-portal">
    <table class="table mb-0 align-middle">
        <thead class="table-light"><tr><th>Resident name</th><th>Room</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $user->avatarUrl() }}" width="36" height="36" class="rounded-circle" alt="">
                        <div>
                            <div class="resident-name">{{ $user->name }}</div>
                            <small class="text-muted">{{ $user->email }}</small>
                        </div>
                    </div>
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.registrations.room', $user) }}">
                        @csrf
                        <select name="room_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($rooms as $r)<option value="{{ $r->id }}" @selected($user->room_id==$r->id)>{{ $r->label }}</option>@endforeach
                        </select>
                    </form>
                </td>
                <td><span class="badge status-{{ $user->approval_status === 'approved' ? 'verified' : ($user->approval_status === 'rejected' ? 'rejected' : 'pending') }}">{{ ucfirst($user->approval_status) }}</span></td>
                <td class="d-flex flex-wrap gap-1">
                    <a href="{{ route('admin.registrations.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    @if($user->approval_status === 'pending')
                        <form method="POST" action="{{ route('admin.registrations.approve', $user) }}">@csrf<button class="btn btn-sm btn-success">Approve</button></form>
                        <form method="POST" action="{{ route('admin.registrations.reject', $user) }}">@csrf<button class="btn btn-sm btn-outline-danger">Reject</button></form>
                    @elseif($user->approval_status === 'approved')
                        <form method="POST" action="{{ route('admin.registrations.deactivate', $user) }}">@csrf<button class="btn btn-sm btn-outline-warning">Deactivate</button></form>
                    @elseif($user->approval_status === 'deactivated')
                        <form method="POST" action="{{ route('admin.registrations.reactivate', $user) }}">@csrf<button class="btn btn-sm btn-success">Reactivate</button></form>
                    @endif
                    <form method="POST" action="{{ route('admin.registrations.destroy', $user) }}" onsubmit="return confirm('Permanently delete {{ $user->name }}? Their data will be removed and this cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete account</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="card-footer bg-white">{{ $users->links() }}</div>
</div>
@endsection