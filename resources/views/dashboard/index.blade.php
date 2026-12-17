@extends('layouts.app')
@section('page-title', 'Dashboard')
@section('page-subtitle')
    Welcome back, {{ auth()->user()->displayName() }}
@endsection
@section('content')
@include('partials.christmas-countdown', ['decemberSeason' => now()->month === 12])
@include('partials.round-completed-banner')
<div class="dashboard-hero dashboard-welcome mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div class="position-relative" style="z-index:1">
        <div class="header-chip mb-2 d-inline-block">Block L · {{ auth()->user()->roomLabel() }}</div>
        <h2 class="h5 fw-bold mb-1">Hello, {{ auth()->user()->displayName() }}</h2>
        <p class="small mb-0 opacity-75">Your community hub for electricity, cleaning, and announcements.</p>
    </div>
    <div class="d-flex gap-2 position-relative" style="z-index:1">
        <a href="{{ route('electricity.create') }}" class="btn btn-green-soft btn-sm"><i class="bi bi-lightning-charge me-1"></i> Pay</a>
        <a href="{{ route('announcements.index') }}" class="btn btn-light btn-sm"><i class="bi bi-megaphone me-1"></i> News</a>
    </div>
</div>
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card stat-card stat-card--blue p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">Total Rooms</div>
                    <div class="fs-3 fw-bold" style="color: var(--navy)">{{ $stats['total_rooms'] }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-door-open"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card stat-card stat-card--green p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">Members</div>
                    <div class="fs-3 fw-bold" style="color: var(--navy)">{{ $stats['registered_members'] }}</div>
                </div>
                <div class="stat-icon stat-icon--success"><i class="bi bi-people-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card stat-card p-3">
            <div class="text-muted small">Verified payments</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['electricity_verified'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card stat-card p-3">
            <div class="text-muted small">Pending verification</div>
            <div class="fs-3 fw-bold text-warning">{{ $stats['electricity_pending'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card stat-card p-3">
            <div class="text-muted small">Today's cleaning</div>
            <div class="fw-semibold small mt-1" style="font-size:0.85rem">
                @forelse($stats['upcoming_cleaning'] as $task)
                    <div class="mb-1"><span class="resident-name">{{ $task->responsibleNames() }}</span> <span class="resident-meta">({{ $task->facilityLabel() }})</span></div>
                @empty
                    <span class="text-muted">Not scheduled</span>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card stat-card p-3">
            <div class="text-muted small">Announcements</div>
            <div class="fs-3 fw-bold" style="color: var(--navy)">{{ $stats['announcements_count'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-portal mb-4">
            <div class="card-header bg-white border-0 fw-bold">Electricity summary</div>
            <div class="card-body">
                <p class="mb-1">Total collected (verified): <strong>TZS {{ number_format($stats['total_collected']) }}</strong></p>
                <p class="mb-1">Pending amount: <strong>TZS {{ number_format($stats['pending_amount']) }}</strong></p>
                @if($stats['outstanding'] !== null)
                    <p class="mb-0 text-danger">Outstanding residents this period: <strong>{{ $stats['outstanding'] }}</strong></p>
                @else
                    <p class="mb-0 text-muted small">Outstanding contributions appear after the admin sets amount and deadline.</p>
                @endif
            </div>
        </div>
        <div class="card card-portal">
            <div class="card-header bg-white border-0 fw-bold">Recent activity</div>
            <ul class="list-group list-group-flush">
                @forelse($recentActivities as $log)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $log->description ?? $log->action }}</span>
                        <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                    </li>
                @empty
                    <li class="list-group-item text-muted">No activity yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-portal mb-4">
            <div class="card-header bg-white border-0 fw-bold">Latest advice</div>
            <div class="card-body">
                @forelse($latestAdvice as $post)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="fw-semibold small">{{ $post->subject }}</div>
                        <div class="resident-name small">{{ $post->user->displayName() }}</div>
                        <div class="resident-meta">{{ $post->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No posts yet.</p>
                @endforelse
            </div>
        </div>
        <div class="card card-portal">
            <div class="card-header bg-white border-0 fw-bold">Announcements</div>
            <div class="card-body">
                @forelse($recentAnnouncements as $a)
                    <div class="mb-2"><strong>{{ $a->title }}</strong><br><small class="text-muted">By {{ $a->author->displayName() }} · {{ $a->created_at->format('M j, Y') }}</small></div>
                @empty
                    <p class="text-muted small mb-0">None yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection