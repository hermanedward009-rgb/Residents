@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\User> $members */
    $count = $members->count();
    $collapseId = $collapseId ?? 'toilet-team-' . uniqid();
@endphp
@if($count === 0)
    <p class="small text-muted mb-3">No members assigned yet.</p>
@else
    <div class="toilet-team-compact mb-3">
        <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
            <div class="d-flex align-items-center gap-2">
                <div class="toilet-avatar-stack" aria-hidden="true">
                    @foreach($members->take(5) as $member)
                        <img src="{{ $member->avatarUrl() }}" alt="" title="{{ $member->name }}">
                    @endforeach
                    @if($count > 5)
                        <span class="toilet-avatar-more">+{{ $count - 5 }}</span>
                    @endif
                </div>
                <span class="small text-muted mb-0">{{ $count }} on this rota</span>
            </div>
            <button
                class="btn btn-sm btn-outline-secondary py-0 px-2 toilet-team-toggle"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#{{ $collapseId }}"
                aria-expanded="false"
                aria-controls="{{ $collapseId }}"
            >
                <i class="bi bi-chevron-down me-1"></i> Names
            </button>
        </div>
        <div class="collapse" id="{{ $collapseId }}">
            <ul class="list-unstyled toilet-team-names small mb-0 mt-2">
                @foreach($members as $member)
                    <li class="d-flex align-items-center gap-2 py-1">
                        <img src="{{ $member->avatarUrl() }}" alt="" width="28" height="28" class="rounded-circle border border-white shadow-sm">
                        <span class="fw-semibold">{{ $member->name }}</span>
                        <span class="text-muted">· {{ $member->roomLabel() }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif