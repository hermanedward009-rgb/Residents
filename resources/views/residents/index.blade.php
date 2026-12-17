@extends('layouts.app')
@section('page-title', 'All residents')
@section('page-subtitle', 'Block L directory — message anyone privately')
@section('content')
<div class="card card-portal mb-3">
    <div class="card-body py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <p class="small text-muted mb-0">{{ $residents->count() }} residents in Block L</p>
        <div class="btn-group btn-group-sm resident-view-toggle" role="group" aria-label="Layout">
            <button type="button" class="btn btn-outline-secondary active" data-resident-view="list"><i class="bi bi-list-ul me-1"></i>List</button>
            <button type="button" class="btn btn-outline-secondary" data-resident-view="grid"><i class="bi bi-grid me-1"></i>Cards</button>
        </div>
    </div>
</div>

<div class="resident-directory-list" data-resident-layout="list">
    @foreach($residents as $resident)
        <div class="resident-directory-row card card-portal mb-2">
            <div class="card-body d-flex flex-wrap align-items-center gap-3">
                <img src="{{ $resident->avatarUrl() }}" class="resident-directory-photo" width="56" height="56" alt="">
                <div class="flex-grow-1 min-w-0">
                    <div class="resident-name fw-bold mb-0">{{ $resident->name }}</div>
                    <p class="small text-muted mb-0">{{ $resident->roomLabel() }} @if($resident->phone)· <i class="bi bi-phone"></i> {{ $resident->phone }}@endif</p>
                    @if($resident->status_note)
                        <p class="small fst-italic text-secondary mb-0 mt-1">“{{ Str::limit($resident->status_note, 100) }}”</p>
                    @endif
                </div>
                <div class="ms-auto">
                    @if($resident->id !== $me->id)
                        <a href="{{ route('chat.direct', $resident) }}" class="btn btn-sm btn-navy"><i class="bi bi-chat-dots me-1"></i>Message</a>
                    @else
                        <span class="badge bg-success">You</span>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3 resident-directory-grid d-none" data-resident-layout="grid">
    @foreach($residents as $resident)
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card card-portal h-100 resident-card-v2 text-center">
                <div class="card-body">
                    <img src="{{ $resident->avatarUrl() }}" class="resident-card-v2-photo mb-3" width="80" height="80" alt="">
                    <h2 class="h6 fw-bold resident-name">{{ $resident->name }}</h2>
                    <p class="small text-muted">{{ $resident->roomLabel() }}</p>
                    @if($resident->id !== $me->id)
                        <a href="{{ route('chat.direct', $resident) }}" class="btn btn-sm btn-outline-secondary w-100 mt-2">Message</a>
                    @else
                        <span class="badge bg-success mt-2">You</span>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="text-center mt-4">
    <a href="{{ route('chat.index') }}" class="btn btn-outline-secondary"><i class="bi bi-people me-1"></i>Open chat hub</a>
</div>
@endsection
@push('scripts')
<script>
document.querySelectorAll('[data-resident-view]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const mode = btn.dataset.residentView;
        document.querySelectorAll('[data-resident-view]').forEach((b) => b.classList.toggle('active', b === btn));
        document.querySelectorAll('[data-resident-layout]').forEach((el) => {
            el.classList.toggle('d-none', el.dataset.residentLayout !== mode);
        });
    });
});
</script>
@endpush