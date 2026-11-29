@extends('layouts.app')
@section('page-title', 'All residents')
@section('page-subtitle', 'Everyone in Block L — tap Message to chat privately')
@section('content')
<div class="row g-3">
    @foreach($residents as $resident)
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card card-portal h-100 resident-card">
                <div class="card-body text-center">
                    <img src="{{ $resident->avatarUrl() }}" class="rounded-circle mb-3" width="88" height="88" alt="">
                    <h2 class="h6 fw-bold resident-name mb-1">{{ $resident->name }}</h2>
                    <p class="small text-muted mb-2">{{ $resident->roomLabel() }}</p>
                    @if($resident->status_note)
                        <p class="small fst-italic text-secondary mb-2">“{{ Str::limit($resident->status_note, 80) }}”</p>
                    @endif
                    @if($resident->phone)
                        <p class="small mb-3"><i class="bi bi-phone"></i> {{ $resident->phone }}</p>
                    @endif
                    @if($resident->id !== $me->id)
                        <a href="{{ route('chat.direct', $resident) }}" class="btn btn-sm btn-navy w-100"><i class="bi bi-chat-dots me-1"></i>Message</a>
                    @else
                        <span class="badge bg-success">You</span>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="text-center mt-4">
    <a href="{{ route('chat.index') }}" class="btn btn-outline-secondary"><i class="bi bi-people me-1"></i>Open group chat</a>
</div>
@endsection