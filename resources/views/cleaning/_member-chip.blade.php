@php /** @var \App\Models\User $member */ @endphp
<div class="toilet-member-chip">
    <img src="{{ $member->avatarUrl() }}" alt="" width="48" height="48" class="toilet-member-chip-photo">
    <div>
        <div class="fw-semibold small">{{ $member->name }}</div>
        <div class="text-muted tiny">{{ $member->roomLabel() }}</div>
    </div>
</div>