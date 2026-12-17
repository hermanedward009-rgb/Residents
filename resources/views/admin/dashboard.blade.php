@extends('layouts.app')
@section('page-title', 'Administrator')
@section('page-subtitle', 'Overview, cleanup, and quick links')
@section('content')
@include('partials.christmas-countdown', ['decemberSeason' => now()->month === 12])
@include('partials.round-completed-banner')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card stat-card--gold p-4 h-100">
            <div class="text-muted">Pending registrations</div>
            <div class="display-6 fw-bold text-warning">{{ $pendingRegistrations }}</div>
            <a href="{{ route('admin.registrations') }}" class="small">Review</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card stat-card--blue p-4 h-100">
            <div class="text-muted">Payments to verify</div>
            <div class="display-6 fw-bold" style="color:var(--navy)">{{ $pendingPayments + $pendingInternet }}</div>
            <div class="small text-muted">Electricity {{ $pendingPayments }} · Internet {{ $pendingInternet }}</div>
            <a href="{{ route('admin.electricity') }}" class="small me-2">Electricity</a>
            <a href="{{ route('admin.internet') }}" class="small">Internet</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card stat-card--green p-4 h-100">
            <div class="text-muted">Reports</div>
            <a href="{{ route('admin.reports') }}" class="btn btn-navy mt-2">View reports</a>
        </div>
    </div>
</div>

<div class="card card-portal mb-4">
    <div class="card-header bg-white fw-bold d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span><i class="bi bi-trash3 me-2 text-danger"></i>Clear portal history</span>
        <span class="badge text-bg-light border">Admin only</span>
    </div>
    <div class="card-body">
        <p class="small text-muted mb-3">Remove clutter from the dashboard activity feed and wipe stored notifications for every user. This cannot be undone.</p>
        <div class="d-flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.activity.clear') }}" onsubmit="return confirm('Delete all {{ $activityCount }} activity log entries?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-journal-x me-1"></i>Clear all activity ({{ $activityCount }})
                </button>
            </form>
            <form method="POST" action="{{ route('admin.notifications.clear') }}" onsubmit="return confirm('Delete all {{ $notificationCount }} notifications for every user?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-warning">
                    <i class="bi bi-bell-slash me-1"></i>Clear all notifications ({{ $notificationCount }})
                </button>
            </form>
        </div>
    </div>
</div>

<div class="card card-portal">
    <div class="card-header bg-white fw-bold d-flex align-items-center justify-content-between">
        <span>Recent activity</span>
        @if($recentLogs->isNotEmpty())
            <span class="tiny text-muted">Latest {{ $recentLogs->count() }}</span>
        @endif
    </div>
    <ul class="list-group list-group-flush activity-feed">
        @forelse($recentLogs as $log)
            <li class="list-group-item d-flex justify-content-between gap-3 align-items-start">
                <span>{{ $log->description ?? $log->action }}</span>
                <small class="text-muted text-nowrap">{{ $log->created_at->diffForHumans() }}</small>
            </li>
        @empty
            <li class="list-group-item text-muted">No recent activity.</li>
        @endforelse
    </ul>
</div>
@endsection
