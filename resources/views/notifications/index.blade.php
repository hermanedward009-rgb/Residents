@extends('layouts.app')
@section('page-title', 'Notifications')
@section('content')
<form method="POST" action="{{ route('notifications.read-all') }}" class="mb-3">@csrf<button class="btn btn-outline-secondary btn-sm">Mark all read</button></form>
@forelse($notifications as $n)
    @php $data = $n->data; @endphp
    <div class="card card-portal mb-2 {{ $n->read_at ? '' : 'border-success border-2' }}">
        <div class="card-body d-flex justify-content-between align-items-start gap-2">
            <div>
                <strong>{{ $data['title'] ?? 'Notification' }}</strong>
                <p class="mb-0 small text-muted">{{ $data['message'] ?? '' }}</p>
                <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
            </div>
            <form method="POST" action="{{ route('notifications.read', $n->id) }}">@csrf<button class="btn btn-sm btn-navy">Open</button></form>
        </div>
    </div>
@empty
    <p class="text-muted">No notifications.</p>
@endforelse
{{ $notifications->links() }}
@endsection