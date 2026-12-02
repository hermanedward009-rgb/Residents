@extends('layouts.app')
@section('page-title', 'Electricity')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <div>
        <p class="mb-0 text-muted">Contributions & verification</p>
    </div>
    <a href="{{ route('electricity.create') }}" class="btn btn-navy"><i class="bi bi-plus-lg me-1"></i>Submit payment</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card card-portal p-3"><small class="text-muted">Total collected</small><div class="fw-bold">TZS {{ number_format($summary['total_collected']) }}</div></div></div>
    <div class="col-md-3"><div class="card card-portal p-3"><small class="text-muted">Pending</small><div class="fw-bold text-warning">{{ $summary['pending_count'] }} (TZS {{ number_format($summary['pending_amount']) }})</div></div></div>
    @if(isset($summary['outstanding_rooms']))
        <div class="col-md-3"><div class="card card-portal p-3"><small class="text-muted">Outstanding rooms</small><div class="fw-bold text-danger">{{ $summary['outstanding_rooms'] }}</div></div></div>
        <div class="col-md-3"><div class="card card-portal p-3"><small class="text-muted">Due</small><div class="fw-bold">{{ $summary['period_end']?->format('M j, Y') }} · TZS {{ number_format($summary['contribution_amount'] ?? 0) }}</div></div></div>
    @endif
</div>

<div class="card card-portal mb-3">
    <div class="card-body">
        <form class="row g-2 align-items-end" method="GET">
            <div class="col-md-2"><label class="form-label small">Room</label><select name="room_id" class="form-select form-select-sm"><option value="">All</option>@foreach($rooms as $r)<option value="{{ $r->id }}" @selected(request('room_id')==$r->id)>{{ $r->label }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label small">Resident</label><select name="user_id" class="form-select form-select-sm"><option value="">All</option>@foreach($residents as $res)<option value="{{ $res->id }}" @selected(request('user_id')==$res->id)>{{ $res->name }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label small">Status</label><select name="status" class="form-select form-select-sm"><option value="">All</option>@foreach(['pending','verified','rejected'] as $st)<option value="{{ $st }}" @selected(request('status')==$st)>{{ $st === 'verified' ? 'Paid' : ucfirst($st) }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label small">From</label><input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}"></div>
            <div class="col-md-2"><label class="form-label small">To</label><input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}"></div>
            <div class="col-md-2"><button class="btn btn-outline-secondary btn-sm w-100">Filter</button></div>
        </form>
    </div>
</div>

<div class="card card-portal">
    <div class="table-responsive">
        <table class="table table-hover table-portal mb-0">
            <thead class="table-light"><tr>
                <th>Resident</th><th>Room</th><th>Amount (TZS)</th><th>Date</th><th>Token</th><th>Screenshot</th><th>Status</th>
            </tr></thead>
            <tbody>
            @forelse($payments as $p)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $p->user->avatarUrl() }}" width="40" height="40" class="rounded-circle border border-2 border-white shadow-sm" alt="">
                            <span class="resident-name">{{ $p->user->name }}</span>
                        </div>
                    </td>
                    <td>{{ $p->room->label }}</td>
                    <td>{{ number_format($p->amount) }}</td>
                    <td>{{ $p->payment_date->format('Y-m-d') }}</td>
                    <td class="font-monospace small">{{ $p->meter_token ?? '—' }}</td>
                    <td>@if($p->receipt_path)<a href="{{ asset('storage/'.$p->receipt_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>@else—@endif</td>
                    <td><span class="badge rounded-pill status-{{ $p->status === 'verified' ? 'verified' : ($p->status === 'rejected' ? 'rejected' : 'pending') }}">{{ $p->status === 'verified' ? 'Paid' : ucfirst($p->status) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No payment records yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $payments->links() }}</div>
</div>
@endsection