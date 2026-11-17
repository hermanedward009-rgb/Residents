@extends('layouts.app')
@section('page-title', 'Cleaning schedule')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card card-portal toilet-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-droplet-half fs-4 text-success"></i>
                <h2 class="h6 fw-bold mb-0">Small toilet</h2>
            </div>
            <ul class="list-group list-group-flush">
                @forelse($toiletSmall as $item)
                    <li class="list-group-item px-0 d-flex justify-content-between flex-wrap gap-2">
                        <span><strong>{{ $item->dayName() }}</strong></span>
                        <span class="resident-name">{{ $item->responsibleNames() }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">No schedule — ask admin to assign.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-portal toilet-card toilet-large p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-droplet fs-4" style="color:var(--navy)"></i>
                <h2 class="h6 fw-bold mb-0">Large toilet</h2>
            </div>
            <ul class="list-group list-group-flush">
                @forelse($toiletLarge as $item)
                    <li class="list-group-item px-0 d-flex justify-content-between flex-wrap gap-2">
                        <span><strong>{{ $item->dayName() }}</strong></span>
                        <span class="resident-name">{{ $item->responsibleNames() }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">No schedule — ask admin to assign.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<h3 class="h6 fw-bold mb-3" style="color:var(--navy)">Weekly timetable</h3>
<div class="row g-4">
    @foreach($days as $day)
        <div class="col-md-6 col-lg-4">
            <div class="card card-portal h-100">
                <div class="card-header bg-white fw-bold">{{ $day['name'] }}</div>
                <ul class="list-group list-group-flush">
                    @forelse($day['items'] as $item)
                        <li class="list-group-item">
                            <div class="small text-muted">{{ $item->facilityLabel() }}</div>
                            <div class="resident-name">{{ $item->responsibleNames() }}</div>
                            @if($item->notes)<small class="text-muted d-block">{{ $item->notes }}</small>@endif
                        </li>
                    @empty
                        <li class="list-group-item text-muted">—</li>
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