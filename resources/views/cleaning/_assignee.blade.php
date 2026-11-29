@php
    /** @var \App\Models\CleaningSchedule $slot */
    $people = $slot->assignedResidents();
@endphp
@if($people->isEmpty())
    <div class="toilet-assignee toilet-assignee--empty">
        <span class="toilet-assignee-placeholder"><i class="bi bi-person-dash"></i></span>
        <span class="text-muted small">Unassigned</span>
    </div>
@else
    @foreach($people as $person)
        <div class="toilet-assignee">
            <img src="{{ $person->avatarUrl() }}" alt="" class="toilet-assignee-photo" width="40" height="40">
            <div class="toilet-assignee-meta">
                <span class="toilet-assignee-name">{{ $person->name }}</span>
                <span class="toilet-assignee-room">{{ $person->roomLabel() }}</span>
            </div>
        </div>
    @endforeach
@endif