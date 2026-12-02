@extends('layouts.app')
@section('page-title', 'Internet')
@section('page-subtitle', 'Contributions — admin must approve each payment')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <p class="mb-0 text-muted small">Everyone sees name, photo, room, amount, date, and status.</p>
    <a href="{{ route('internet.create') }}" class="btn btn-navy"><i class="bi bi-plus-lg me-1"></i>Record payment</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-portal p-3">
            <small class="text-muted">Approved total</small>
            <div class="fw-bold">TZS {{ number_format($summary['total_collected']) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-portal p-3">
            <small class="text-muted">Awaiting admin</small>
            <div class="fw-bold text-warning">{{ $summary['pending_count'] }} (TZS {{ number_format($summary['pending_amount']) }})</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-portal p-3">
            <small class="text-muted">Approved payments</small>
            <div class="fw-bold">{{ $summary['verified_count'] }}</div>
        </div>
    </div>
</div>

<div class="card card-portal mb-3">
    <div class="card-body">
        <form class="row g-2 align-items-end" method="GET">
            <div class="col-md-2">
                <label class="form-label small">Room</label>
                <select name="room_id" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach($rooms as $r)
                        <option value="{{ $r->id }}" @selected(request('room_id') == $r->id)>{{ $r->label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach(['pending', 'verified', 'rejected'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st === 'verified' ? 'Approved' : ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">From</label>
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">To</label>
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary btn-sm w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card card-portal">
    <div class="table-responsive">
        <table class="table table-hover table-portal mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Resident</th>
                    <th>Room</th>
                    <th>Amount (TZS)</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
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
                    <td>{{ $p->payment_date->format('M j, Y') }}</td>
                    <td>
                        <span class="badge rounded-pill status-{{ $p->status === 'verified' ? 'verified' : ($p->status === 'rejected' ? 'rejected' : 'pending') }}">
                            {{ $p->status === 'verified' ? 'Approved' : ucfirst($p->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No internet payments recorded yet.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $payments->links() }}</div>
</div>
@endsection