@extends('layouts.app')
@section('page-title', 'Verify electricity')
@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('admin.electricity.create') }}" class="btn btn-navy btn-sm"><i class="bi bi-plus-lg me-1"></i>Record payment for resident</a>
</div>
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card card-portal p-4">
            <h3 class="h6 fw-bold">Contribution settings</h3>
            <form method="POST" action="{{ route('admin.electricity.settings') }}">
                @csrf
                <div class="mb-2"><label class="form-label small">Round number</label><input type="number" min="1" name="round_number" class="form-control" value="{{ old('round_number', $settings?->round_number ?? \App\Models\ElectricitySetting::nextRoundNumber()) }}" required><p class="small text-muted mb-0">Ascending rounds: 1, 2, 3… shown on the electricity report.</p></div>
                <div class="mb-2"><label class="form-label small">Amount (TZS)</label><input type="number" step="1" name="contribution_amount" class="form-control" value="{{ $settings?->contribution_amount }}"></div>
                <div class="mb-2"><label class="form-label small">Period start</label><input type="date" name="period_start" class="form-control" value="{{ $settings?->period_start?->format('Y-m-d') }}"></div>
                <div class="mb-2"><label class="form-label small">Period end (deadline)</label><input type="date" name="period_end" class="form-control" value="{{ $settings?->period_end?->format('Y-m-d') }}"></div>
                <div class="mb-2"><label class="form-label small">Notes</label><textarea name="notes" class="form-control" rows="2">{{ $settings?->notes }}</textarea></div>
                <button class="btn btn-navy btn-sm">Save settings</button>
            </form>
        </div>
    </div>
</div>
<div class="table-responsive card card-portal">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>Resident</th>
                <th>Room</th>
                <th>Amount</th>
                <th>Token</th>
                <th>Method</th>
                <th>Date</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @foreach($payments as $p)
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $p->user->avatarUrl() }}" width="36" height="36" class="rounded-circle border border-2 border-white shadow-sm" alt="">
                        <span class="resident-name">{{ $p->user->name }}</span>
                    </div>
                </td>
                <td>{{ $p->room->label }}</td>
                <td>{{ number_format($p->amount) }}</td>
                <td>
                    @if($p->meter_token)
                        <code class="user-select-all">{{ $p->meter_token }}</code>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td class="small">{{ $p->payment_method }}</td>
                <td>{{ $p->payment_date->format('Y-m-d') }}</td>
                <td>{{ $p->status === 'verified' ? 'Paid' : ucfirst($p->status) }}</td>
                <td>
                    @if($p->status === 'pending')
                        <form class="d-inline" method="POST" action="{{ route('admin.electricity.verify', $p) }}">@csrf<button class="btn btn-sm btn-success">Verify</button></form>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#reject{{ $p->id }}">Reject</button>
                        <div class="modal fade" id="reject{{ $p->id }}" tabindex="-1">
                            <div class="modal-dialog"><form method="POST" action="{{ route('admin.electricity.reject', $p) }}" class="modal-content">@csrf
                                <div class="modal-header"><h5 class="modal-title">Reject payment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body"><textarea name="admin_notes" class="form-control" placeholder="Reason (optional)"></textarea></div>
                                <div class="modal-footer"><button class="btn btn-danger">Reject</button></div>
                            </form></div>
                        </div>
                    @endif
                    @if($p->receiptUrl())<a href="{{ $p->receiptUrl() }}" target="_blank" rel="noopener" class="btn btn-sm btn-link">Receipt</a>@endif
                    <form class="d-inline" method="POST" action="{{ route('admin.electricity.destroy', $p) }}" onsubmit="return confirm('Permanently delete this electricity payment for {{ $p->user->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="card-footer bg-white">{{ $payments->links() }}</div>
</div>
@endsection