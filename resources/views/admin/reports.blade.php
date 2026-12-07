@extends('layouts.app')
@section('page-title', 'Reports')
@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
@if(!$settings)
    <div class="alert alert-warning">
        No electricity period is configured yet.
        <a href="{{ route('admin.electricity') }}">Open Verify electricity</a> to set the round number, amount, and period dates before generating the round report.
    </div>
@elseif(!$settings->period_start || !$settings->period_end)
    <div class="alert alert-info">
        Period dates are optional. This round report uses <strong>verified</strong> electricity payments (latest per room), the same as Verify electricity.
        <a href="{{ route('admin.electricity') }}">Set period dates</a> if you want them shown on the PDF.
    </div>
@endif
<div class="card card-portal mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Electricity round report</h2>
                <p class="text-muted small mb-0">One row per room (all {{ \App\Models\Room::count() }} rooms). Download anytime; unpaid rooms are marked in red. Store the round when every room has a verified payment for the period.</p>
            </div>
            @if($settings)
                <span class="badge bg-warning text-dark">Round {{ $settings->round_number ?? $roundSnapshot['round_number'] }}</span>
            @endif
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-3"><div class="border rounded-3 p-3 bg-white"><small class="text-muted">Collected (verified)</small><div class="fw-bold">TZS {{ number_format($roundSnapshot['total_collected']) }}</div></div></div>
            <div class="col-md-3"><div class="border rounded-3 p-3 bg-white"><small class="text-muted">Unpaid rooms</small><div class="fw-bold {{ $roundSnapshot['unpaid_count'] ? 'text-danger' : 'text-success' }}">{{ $roundSnapshot['unpaid_count'] }}</div></div></div>
            <div class="col-md-3"><div class="border rounded-3 p-3 bg-white"><small class="text-muted">Round status</small><div class="fw-bold {{ ($roundSnapshot['round_status'] ?? '') === 'Complete' ? 'text-success' : 'text-primary' }}">{{ $roundSnapshot['round_status'] ?? 'In progress' }}</div><small class="text-muted">From verified payments per room</small></div></div>
            <div class="col-md-3"><div class="border rounded-3 p-3 bg-white"><small class="text-muted">Next suggested round #</small><div class="fw-bold">{{ $suggestedNextRound }}</div></div></div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.reports.electricity.preview') }}" class="btn btn-navy"><i class="bi bi-eye me-1"></i> View report</a>
            <a href="{{ route('admin.reports.electricity.download') }}" class="btn btn-outline-danger"><i class="bi bi-file-pdf me-1"></i> Download PDF</a>
            @if($roundSnapshot['all_rooms_paid'] ?? $roundSnapshot['all_residents_paid'])
                <form method="post" action="{{ route('admin.reports.electricity.archive') }}" class="d-inline" onsubmit="return confirm('Store this round as an official archived report?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-success"><i class="bi bi-archive me-1"></i> Store Round {{ $roundSnapshot['round_number'] }}</button>
                </form>
            @else
                <span class="align-self-center small text-muted">Archive unlocks when all rooms have a verified payment for this period.</span>
            @endif
            <a href="{{ route('admin.reports.excel') }}" class="btn btn-outline-secondary btn-sm ms-auto"><i class="bi bi-file-excel"></i> Excel export</a>
        </div>
    </div>
</div>

@if($archivedRounds->count())
    <div class="card card-portal mb-4">
        <div class="card-header bg-white fw-bold">Stored round reports</div>
        <table class="table table-portal mb-0">
            <thead class="table-light"><tr><th>Round</th><th>Finalized</th><th>Total TZS</th><th>Rooms</th><th></th></tr></thead>
            <tbody>
                @foreach($archivedRounds as $arch)
                    <tr>
                        <td>Round {{ $arch->round_number }}</td>
                        <td>{{ $arch->finalized_at->format('j M Y H:i') }}</td>
                        <td>{{ number_format($arch->total_collected) }}</td>
                        <td>{{ $arch->resident_count }}</td>
                        <td><a href="{{ route('admin.reports.archive.download', $arch) }}" class="btn btn-sm btn-outline-danger">PDF</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-portal">
            <div class="card-header bg-white fw-bold">Contributions by room</div>
            <table class="table mb-0">
                <thead><tr><th>Room</th><th>Total TZS</th><th>Payments</th></tr></thead>
                <tbody>
                    @foreach($byRoom as $row)
                        <tr><td>{{ $row['room'] }}</td><td>{{ number_format($row['total']) }}</td><td>{{ $row['count'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-portal">
            <div class="card-header bg-white fw-bold">Monthly history</div>
            <ul class="list-group list-group-flush">
                @foreach($monthly as $m)
                    <li class="list-group-item d-flex justify-content-between"><span>{{ $m->month }}</span><strong>TZS {{ number_format($m->total) }}</strong></li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@if($outstanding->count())
    <div class="card card-portal mt-4">
        <div class="card-header bg-white fw-bold text-danger">Outstanding (current period)</div>
        <ul class="list-group list-group-flush">
            @foreach($outstanding as $room)
                <li class="list-group-item">Room {{ $room->label }}</li>
            @endforeach
        </ul>
    </div>
@endif
@endsection