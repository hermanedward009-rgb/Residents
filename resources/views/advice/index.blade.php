@extends('layouts.app')
@section('page-title', 'Advice & Suggestions')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-portal p-4">
            <h3 class="h6 fw-bold mb-3">Publish a message</h3>
            <form method="POST" action="{{ route('advice.store') }}">
                @csrf
                <div class="mb-2"><select name="category" class="form-select" required>@foreach($categories as $c)<option value="{{ $c }}">{{ $c }}</option>@endforeach</select></div>
                <div class="mb-2"><input name="subject" class="form-control" placeholder="Subject" required></div>
                <div class="mb-2"><textarea name="body" class="form-control" rows="4" placeholder="Your message..." required></textarea></div>
                <button class="btn btn-navy w-100">Publish</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        @foreach($posts as $post)
            <div class="card card-portal mb-3">
                <div class="card-body">
                    <div class="d-flex gap-3">
                        <img src="{{ $post->user->avatarUrl() }}" width="48" height="48" class="rounded-circle" alt="">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between flex-wrap gap-2">
                                <div><span class="resident-name">{{ $post->user->displayName() }}</span> <span class="resident-meta">· {{ $post->user->roomLabel() }}</span></div>
                                <span class="badge bg-light text-dark">{{ $post->category }}</span>
                            </div>
                            <h3 class="h6 fw-bold mt-2">{{ $post->subject }}</h3>
                            <p class="mb-2">{{ $post->body }}</p>
                            <small class="text-muted">{{ $post->created_at->format('M j, Y g:i A') }}</small>
                            <div class="d-flex gap-2 mt-3">
                                <form method="POST" action="{{ route('advice.like', $post) }}">@csrf<button class="btn btn-sm btn-outline-success"><i class="bi bi-hand-thumbs-up"></i> {{ $post->likes_count }}</button></form>
                                @if(auth()->user()->isAdmin() || auth()->id() === $post->user_id)
                                    <form method="POST" action="{{ route('advice.destroy', $post) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>
                                @endif
                            </div>
                        </div>
                    </div>
                    @if($post->comments->count())
                        <hr>
                        @foreach($post->comments as $comment)
                            <div class="small mb-2 ps-5"><strong>{{ $comment->user->name }}:</strong> {{ $comment->body }}</div>
                        @endforeach
                    @endif
                    <form class="mt-3 ps-5" method="POST" action="{{ route('advice.comment', $post) }}">@csrf
                        <div class="input-group input-group-sm">
                            <input name="body" class="form-control" placeholder="Add a comment..." required>
                            <button class="btn btn-navy">Reply</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
        {{ $posts->links() }}
    </div>
</div>
@endsection