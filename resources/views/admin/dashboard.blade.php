@extends('layouts.app')
@section('page-title', 'Administrator')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-4">
            <div class="text-muted">Pending registrations</div>
            <div class="display-6 fw-bold text-warning">{{ $pendingRegistrations }}</div>
            <a href="{{ route('admin.registrations') }}" class="small">Review</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-4">
            <div class="text-muted">Payments to verify</div>
            <div class="display-6 fw-bold" style="color:var(--navy)">{{ $pendingPayments }}</div>
            <a href="{{ route('admin.electricity') }}" class="small">Open</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-4">
            <div class="text-muted">Reports</div>
            <a href="{{ route('admin.reports') }}" class="btn btn-navy mt-2">View reports</a>
        </div>
    </div>
</div>
<div class="card card-portal">
    <div class="card-header bg-white fw-bold">Activity log</div>
    <ul class="list-group list-group-flush">
        @foreach($recentLogs as $log)
            <li class="list-group-item">{{ $log->description ?? $log->action }} <small class="text-muted float-end">{{ $log->created_at->diffForHumans() }}</small></li>
        @endforeach
    </ul>
</div>
@endsection