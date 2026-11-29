@extends('layouts.app')
@section('page-title', 'Toilet & cleaning schedule')
@section('page-subtitle', 'Who cleans each day — photo and full name on the timetable')
@section('content')
@if(auth()->user()->isAdmin())
    <div class="alert alert-info d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <span class="small mb-0"><i class="bi bi-info-circle me-1"></i> Residents only view this page. You manage assignments under <strong>Manage toilet rota</strong>.</span>
        <a href="{{ route('admin.cleaning.toilets') }}" class="btn btn-navy btn-sm"><i class="bi bi-pencil-square me-1"></i> Manage toilet schedule</a>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card card-portal toilet-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-droplet-half fs-5 text-success"></i>
                <h2 class="h6 fw-bold mb-0">Small toilet</h2>
            </div>
            @include('cleaning._member-team-compact', ['members' => $toiletSmallTeam, 'collapseId' => 'smallToiletTeam'])
            <h3 class="h6 text-muted mb-2 mt-1">Weekly rota</h3>
            <ul class="list-group list-group-flush toilet-day-list">
                @forelse($toiletSmall as $item)
                    <li class="list-group-item px-0 py-3">
                        <div class="fw-bold small text-uppercase text-muted mb-2 letter-day">{{ $item->dayName() }}</div>
                        @include('cleaning._assignee', ['slot' => $item])
                        @if($item->notes)
                            <small class="text-muted d-block mt-1 ms-5 ps-2">{{ $item->notes }}</small>
                        @endif
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">No days scheduled — ask admin to assign.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-portal toilet-card toilet-large p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-droplet fs-5" style="color:var(--navy)"></i>
                <h2 class="h6 fw-bold mb-0">Large toilet</h2>
            </div>
            @include('cleaning._member-team-compact', ['members' => $toiletLargeTeam, 'collapseId' => 'largeToiletTeam'])
            <h3 class="h6 text-muted mb-2 mt-1">Weekly rota</h3>
            <ul class="list-group list-group-flush toilet-day-list">
                @forelse($toiletLarge as $item)
                    <li class="list-group-item px-0 py-3">
                        <div class="fw-bold small text-uppercase text-muted mb-2 letter-day">{{ $item->dayName() }}</div>
                        @include('cleaning._assignee', ['slot' => $item])
                        @if($item->notes)
                            <small class="text-muted d-block mt-1 ms-5 ps-2">{{ $item->notes }}</small>
                        @endif
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">No days scheduled — ask admin to assign.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<h3 class="h6 fw-bold mb-3" style="color:var(--navy)">Full week at a glance</h3>
<div class="row g-4">
    @foreach($days as $day)
        <div class="col-md-6 col-lg-4">
            <div class="card card-portal h-100 toilet-day-card">
                <div class="card-header bg-white fw-bold">{{ $day['name'] }}</div>
                <ul class="list-group list-group-flush">
                    @forelse($day['items']->whereIn('facility', ['toilet_small', 'toilet_large']) as $item)
                        <li class="list-group-item">
                            <div class="small text-muted mb-2">{{ $item->facilityLabel() }}</div>
                            @include('cleaning._assignee', ['slot' => $item])
                            @if($item->notes)<small class="text-muted d-block mt-2">{{ $item->notes }}</small>@endif
                        </li>
                    @empty
                        <li class="list-group-item text-muted small">No toilet duty this day.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    @endforeach
</div>
@if($recentCompletions->count())
    <div class="card card-portal mt-4">
        <div class="card-header bg-white fw-bold">Recent completions</div>
        <ul class="list-group list-group-flush">
            @foreach($recentCompletions as $c)
                <li class="list-group-item">
                    <span class="resident-name">{{ $c->room?->registeredMemberNames() ?: '—' }}</span>
                    — {{ \App\Models\CleaningSchedule::FACILITIES[$c->facility ?? 'room'] ?? 'Area' }}
                    · {{ $c->scheduled_date->format('M j, Y') }}
                    @if($c->completed)<span class="badge status-verified">Done</span>@endif
                </li>
            @endforeach
        </ul>
    </div>
@endif
@endsection