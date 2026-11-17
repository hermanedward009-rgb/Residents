@extends('layouts.app')
@section('page-title', 'New announcement')
@section('content')
<div class="card card-portal p-4 col-lg-8">
    <form method="POST" action="{{ route('admin.announcements.store') }}">
        @csrf
        <div class="mb-3"><label class="form-label">Title</label><input name="title" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Message</label><textarea name="body" class="form-control" rows="6" required></textarea></div>
        <div class="form-check mb-3"><input type="checkbox" name="is_pinned" value="1" class="form-check-input" id="pin"><label class="form-check-label" for="pin">Pin to top</label></div>
        <button class="btn btn-navy">Publish</button>
    </form>
</div>
@endsection