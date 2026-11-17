@extends('layouts.app')
@section('page-title', 'Cleaning admin')
@section('content')
<div class="mb-3 d-flex flex-wrap gap-2">
    <a href="{{ route('admin.cleaning.toilets') }}" class="btn btn-navy"><i class="bi bi-droplet me-1"></i> Edit toilet timetable</a>
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-portal p-4">
            <h3 class="h6 fw-bold">Assign schedule</h3>
            <p class="small text-muted">For toilets, use <a href="{{ route('admin.cleaning.toilets') }}">toilet timetable</a> to arrange the full week.</p>
            <form method="POST" action="{{ route('admin.cleaning.store') }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label">Area to clean</label>
                    <select name="facility" class="form-select" required>
                        @foreach(\App\Models\CleaningSchedule::FACILITIES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Responsible room (shows member names)</label>
                    <select name="room_id" class="form-select" required>
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->registeredMemberNames() ?: $r->label.' (empty)' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2"><label class="form-label">Day</label><select name="day_of_week" class="form-select">@foreach(\App\Models\CleaningSchedule::dayNames() as $i => $d)<option value="{{ $i }}">{{ $d }}</option>@endforeach</select></div>
                <div class="mb-2"><label class="form-label">Notes</label><input name="notes" class="form-control"></div>
                <button class="btn btn-navy w-100">Save</button>
            </form>
            <hr>
            <h3 class="h6 fw-bold">Mark completed</h3>
            <form method="POST" action="{{ route('admin.cleaning.complete') }}">
                @csrf
                <select name="facility" class="form-select mb-2" required>
                    @foreach(\App\Models\CleaningSchedule::FACILITIES as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
                <select name="room_id" class="form-select mb-2" required>
                    @foreach($rooms as $r)
                        <option value="{{ $r->id }}">{{ $r->registeredMemberNames() ?: $r->label }}</option>
                    @endforeach
                </select>
                <input type="date" name="scheduled_date" class="form-control mb-2" required value="{{ date('Y-m-d') }}">
                <button class="btn btn-outline-success w-100">Mark done</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="table-responsive card card-portal">
            <table class="table mb-0">
                <thead><tr><th>Day</th><th>Area</th><th>Responsible (names)</th><th>Notes</th><th></th></tr></thead>
                <tbody>
                    @foreach($schedules as $s)
                        <tr>
                            <td>{{ $s->dayName() }}</td>
                            <td>{{ $s->facilityLabel() }}</td>
                            <td class="resident-name">{{ $s->responsibleNames() }}</td>
                            <td>{{ $s->notes ?? '—' }}</td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editSchedule{{ $s->id }}">Edit</button>
                                <form class="d-inline" method="POST" action="{{ route('admin.cleaning.destroy', $s) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($schedules as $s)
    <div class="modal fade" id="editSchedule{{ $s->id }}" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('admin.cleaning.update', $s) }}" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Area</label>
                        <select name="facility" class="form-select">
                            @foreach(\App\Models\CleaningSchedule::FACILITIES as $key => $label)
                                <option value="{{ $key }}" @selected($s->facility === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Day</label>
                        <select name="day_of_week" class="form-select">
                            @foreach(\App\Models\CleaningSchedule::dayNames() as $i => $d)
                                <option value="{{ $i }}" @selected($s->day_of_week == $i)>{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Responsible room</label>
                        <select name="room_id" class="form-select" required>
                            @foreach($rooms as $r)
                                <option value="{{ $r->id }}" @selected($s->room_id == $r->id)>{{ $r->registeredMemberNames() ?: $r->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Notes</label>
                        <input name="notes" class="form-control" value="{{ $s->notes }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-navy">Save changes</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection