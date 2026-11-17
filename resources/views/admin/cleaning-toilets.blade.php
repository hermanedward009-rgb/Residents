@extends('layouts.app')
@section('page-title', 'Toilet timetable')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted mb-0 small">Assign and arrange who cleans the <strong>small</strong> and <strong>large</strong> toilet each day of the week.</p>
    </div>
    <a href="{{ route('admin.cleaning') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-list-task"></i> All schedules</a>
</div>

<form method="POST" action="{{ route('admin.cleaning.toilets.sync') }}" id="toiletTimetableForm">
    @csrf
    @foreach(\App\Models\CleaningSchedule::TOILET_FACILITIES as $facility)
        @php
            $title = $facility === 'toilet_small' ? 'Small toilet' : 'Large toilet';
            $icon = $facility === 'toilet_small' ? 'droplet-half' : 'droplet';
            $cardClass = $facility === 'toilet_small' ? 'toilet-card' : 'toilet-card toilet-large';
        @endphp
        <div class="card card-portal {{ $cardClass }} mb-4 overflow-hidden">
            <div class="card-header bg-white d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-{{ $icon }} text-success fs-5"></i>
                    <h2 class="h6 mb-0 fw-bold">{{ $title }} — weekly rota</h2>
                </div>
                <div class="btn-group btn-group-sm" role="group" aria-label="Reorder {{ $title }}">
                    <button type="button" class="btn btn-outline-secondary" onclick="rotateToiletDays('{{ $facility }}', -1)" title="Shift rota one day earlier"><i class="bi bi-arrow-left-circle"></i> Rotate</button>
                    <button type="button" class="btn btn-outline-secondary" onclick="rotateToiletDays('{{ $facility }}', 1)" title="Shift rota one day later"><i class="bi bi-arrow-right-circle"></i> Rotate</button>
                    <button type="button" class="btn btn-outline-danger" onclick="clearToiletRow('{{ $facility }}')">Clear</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered timetable-grid mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            @foreach($days as $i => $dayName)
                                <th class="text-center day-col" data-day="{{ $i }}">{{ $dayName }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            @foreach($days as $i => $dayName)
                                @php $slot = $grid[$facility][$i] ?? null; @endphp
                                <td class="p-2">
                                    <label class="form-label small fw-semibold text-muted mb-1 d-block">Responsible</label>
                                    <select name="timetable[{{ $facility }}][{{ $i }}]" class="form-select form-select-sm toilet-slot" data-facility="{{ $facility }}" data-day="{{ $i }}">
                                        <option value="">— Unassigned —</option>
                                        @foreach($rooms as $r)
                                            <option value="{{ $r->id }}" @selected($slot?->room_id == $r->id)>
                                                {{ $r->registeredMemberNames() ?: $r->label.' (empty)' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label class="form-label small text-muted mt-2 mb-0">Notes</label>
                                    <input type="text" name="notes[{{ $facility }}][{{ $i }}]" class="form-control form-control-sm" placeholder="Optional" value="{{ $slot?->notes }}">
                                    @if($slot)
                                        <small class="text-muted d-block mt-1">Last saved</small>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

    <div class="d-flex flex-wrap gap-2 sticky-bottom-timetable">
        <button type="submit" class="btn btn-navy px-4"><i class="bi bi-save me-1"></i> Save toilet timetable</button>
        <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('toiletTimetableForm').reset()">Reset form</button>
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