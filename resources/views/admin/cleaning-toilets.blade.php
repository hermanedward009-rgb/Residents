@extends('layouts.app')
@section('page-title', 'Manage toilet schedule')
@section('page-subtitle', 'Admin only — assign each member to small or large toilet, then set the weekly rota')
@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card card-portal mb-4 border-start border-4 border-success">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <div>
                <h2 class="h6 fw-bold mb-1"><i class="bi bi-shield-lock me-1"></i> Administrator controls</h2>
                <p class="small text-muted mb-0">Residents only <strong>view</strong> the toilet schedule. Changes here are visible to everyone instantly.</p>
            </div>
            <a href="{{ route('cleaning.index') }}" class="btn btn-outline-secondary btn-sm">Preview resident view</a>
        </div>
    </div>
</div>

<div class="card card-portal mb-4">
    <div class="card-header bg-white">
        <h2 class="h6 fw-bold mb-0"><i class="bi bi-people me-2"></i>Step 1 — Assign members to a toilet (fixed)</h2>
    </div>
    <div class="card-body">
        <p class="small text-muted">Each resident cleans <strong>either</strong> the small toilet <strong>or</strong> the large toilet for their whole stay — they do not switch.</p>
        <form method="POST" action="{{ route('admin.cleaning.toilets.members') }}">
            @csrf
            <div class="table-responsive">
                <table class="table table-portal align-middle mb-0">
                    <thead><tr><th>Member</th><th>Room</th><th>Small toilet</th><th>Large toilet</th><th>Not on toilet duty</th></tr></thead>
                    <tbody>
                        @forelse($residents as $resident)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $resident->avatarUrl() }}" alt="" width="36" height="36" class="rounded-circle border border-2 border-white shadow-sm">
                                        <span class="resident-name fw-semibold">{{ $resident->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $resident->roomLabel() }}</td>
                                <td class="text-center">
                                    <input type="radio" name="duties[{{ $resident->id }}]" value="toilet_small" @checked($resident->toilet_duty === 'toilet_small')>
                                </td>
                                <td class="text-center">
                                    <input type="radio" name="duties[{{ $resident->id }}]" value="toilet_large" @checked($resident->toilet_duty === 'toilet_large')>
                                </td>
                                <td class="text-center">
                                    <input type="radio" name="duties[{{ $resident->id }}]" value="" @checked(!$resident->toilet_duty)>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted text-center py-3">No approved residents yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($residents->isNotEmpty())
                <button type="submit" class="btn btn-navy mt-3"><i class="bi bi-save me-1"></i> Save member assignments</button>
            @endif
        </form>
        <div class="row g-2 mt-3 small">
            <div class="col-md-6"><span class="badge bg-success-subtle text-success">Small: {{ $byDuty['toilet_small']->count() }} members</span></div>
            <div class="col-md-6"><span class="badge bg-primary-subtle text-primary">Large: {{ $byDuty['toilet_large']->count() }} members</span></div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.cleaning.toilets.sync') }}" id="toiletTimetableForm">
    @csrf
    <div class="card card-portal mb-3 border-0 bg-transparent shadow-none">
        <div class="card-body px-0 pt-0">
            <h2 class="h6 fw-bold mb-1">Step 2 — Weekly day-by-day rota</h2>
            <p class="small text-muted mb-0">Pick which member is on duty each day (only members assigned to that toilet in step 1 appear).</p>
        </div>
    </div>

    @foreach(\App\Models\CleaningSchedule::TOILET_FACILITIES as $facility)
        @php
            $title = $facility === 'toilet_small' ? 'Small toilet' : 'Large toilet';
            $icon = $facility === 'toilet_small' ? 'droplet-half' : 'droplet';
            $cardClass = $facility === 'toilet_small' ? 'toilet-card' : 'toilet-card toilet-large';
            $pool = $byDuty[$facility];
        @endphp
        <div class="card card-portal {{ $cardClass }} mb-4 overflow-hidden">
            <div class="card-header bg-white d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-{{ $icon }} text-success fs-5"></i>
                    <h2 class="h6 mb-0 fw-bold">{{ $title }} — weekly rota</h2>
                </div>
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-secondary" onclick="rotateToiletDays('{{ $facility }}', -1)"><i class="bi bi-arrow-left-circle"></i> Rotate</button>
                    <button type="button" class="btn btn-outline-secondary" onclick="rotateToiletDays('{{ $facility }}', 1)"><i class="bi bi-arrow-right-circle"></i> Rotate</button>
                    <button type="button" class="btn btn-outline-danger" onclick="clearToiletRow('{{ $facility }}')">Clear</button>
                </div>
            </div>
            @if($pool->isEmpty())
                <div class="alert alert-warning m-3 mb-0 small">Assign at least one member to the <strong>{{ strtolower($title) }}</strong> in step 1 first.</div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered timetable-grid mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            @foreach($days as $i => $dayName)
                                <th class="text-center day-col">{{ $dayName }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            @foreach($days as $i => $dayName)
                                @php $slot = $grid[$facility][$i] ?? null; @endphp
                                <td class="p-2">
                                    <label class="form-label small fw-semibold text-muted mb-1">Member on duty</label>
                                    <select name="timetable[{{ $facility }}][{{ $i }}]" class="form-select form-select-sm toilet-slot">
                                        <option value="">— Unassigned —</option>
                                        @foreach($pool as $member)
                                            <option value="{{ $member->id }}" @selected($slot?->user_id == $member->id || (!$slot?->user_id && $slot?->room_id == $member->room_id))>
                                                {{ $member->name }} · {{ $member->roomLabel() }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="notes[{{ $facility }}][{{ $i }}]" class="form-control form-control-sm mt-2" placeholder="Notes" value="{{ $slot?->notes }}">
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

    <div class="d-flex flex-wrap gap-2 sticky-bottom-timetable">
        <button type="submit" class="btn btn-navy px-4"><i class="bi bi-save me-1"></i> Save weekly timetable</button>
    </div>
</form>
@endsection

@push('styles')
<style>
    .timetable-grid .day-col { min-width: 130px; font-size: 0.8rem; }
    .timetable-grid td { vertical-align: top; background: #fafbfc; }
    .sticky-bottom-timetable {
        position: sticky;
        bottom: 4.5rem;
        background: linear-gradient(transparent, var(--grey-bg) 30%);
        padding: 1rem 0;
        z-index: 10;
    }
</style>
@endpush

@push('scripts')
<script>
    function rotateToiletDays(facility, direction) {
        const selects = [];
        for (let d = 0; d < 7; d++) {
            const el = document.querySelector(`select[name="timetable[${facility}][${d}]"]`);
            selects.push(el ? el.value : '');
        }
        const rotated = direction < 0
            ? [...selects.slice(1), selects[0]]
            : [selects[6], ...selects.slice(0, 6)];
        for (let d = 0; d < 7; d++) {
            const el = document.querySelector(`select[name="timetable[${facility}][${d}]"]`);
            if (el) el.value = rotated[d];
        }
    }
    function clearToiletRow(facility) {
        if (!confirm('Clear all assignments for this toilet?')) return;
        for (let d = 0; d < 7; d++) {
            const el = document.querySelector(`select[name="timetable[${facility}][${d}]"]`);
            if (el) el.value = '';
        }
    }
</script>
@endpush