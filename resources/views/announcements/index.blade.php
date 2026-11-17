@extends('layouts.app')
@section('page-title', 'Announcements')
@section('content')
@if(auth()->user()->isAdmin())
    <div class="mb-3"><a href="{{ route('admin.announcements.create') }}" class="btn btn-navy"><i class="bi bi-plus-lg"></i> New announcement</a></div>
@endif
@forelse($announcements as $a)
    <div class="card card-portal mb-3">
        <div class="card-body">
            @if($a->is_pinned)<span class="badge bg-success mb-2">Pinned</span>@endif
            <h2 class="h5 fw-bold">{{ $a->title }}</h2>
            <p class="text-muted small mb-2">By {{ $a->author->name }} · {{ $a->created_at->format('M j, Y g:i A') }}</p>
            <p class="mb-0">{{ nl2br(e($a->body)) }}</p>
            @if(auth()->user()->isAdmin())
                <form class="mt-3" method="POST" action="{{ route('admin.announcements.destroy', $a) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
            @endif
        </div>
    </div>
@empty
    <p class="text-muted">No announcements yet.</p>
@endforelse
{{ $announcements->links() }}
@endsection