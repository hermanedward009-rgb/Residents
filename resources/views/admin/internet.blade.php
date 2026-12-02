@extends('layouts.app')
@section('page-title', 'Verify internet payments')
@section('content')
<div class="table-responsive card card-portal">
    <table class="table mb-0 align-middle">
        <thead>
            <tr>
                <th>Resident</th>
                <th>Room</th>
                <th>Amount (TZS)</th>
                <th>Date</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($payments as $p)
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $p->user->avatarUrl() }}" width="36" height="36" class="rounded-circle border border-2 border-white shadow-sm" alt="">
                        <span class="resident-name">{{ $p->user->name }}</span>
                    </div>
                </td>
                <td>{{ $p->room->label }}</td>
                <td>{{ number_format($p->amount) }}</td>
                <td>{{ $p->payment_date->format('Y-m-d') }}</td>
                <td>
                    <span class="badge rounded-pill status-{{ $p->status === 'verified' ? 'verified' : ($p->status === 'rejected' ? 'rejected' : 'pending') }}">
                        {{ $p->status === 'verified' ? 'Approved' : ucfirst($p->status) }}
                    </span>
                </td>
                <td>
                    @if($p->status === 'pending')
                        <form class="d-inline" method="POST" action="{{ route('admin.internet.verify', $p) }}">@csrf<button class="btn btn-sm btn-success">Approve</button></form>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectInternet{{ $p->id }}">Reject</button>
                        <div class="modal fade" id="rejectInternet{{ $p->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('admin.internet.reject', $p) }}" class="modal-content">@csrf
                                    <div class="modal-header"><h5 class="modal-title">Reject payment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body"><textarea name="admin_notes" class="form-control" placeholder="Reason (optional)"></textarea></div>
                                    <div class="modal-footer"><button class="btn btn-danger">Reject</button></div>
                                </form>
                            </div>
                        </div>
                    @elseif($p->admin_notes)
                        <span class="small text-muted" title="{{ $p->admin_notes }}">Note</span>
                    @endif
                    <form class="d-inline" method="POST" action="{{ route('admin.internet.destroy', $p) }}" onsubmit="return confirm('Permanently delete this internet payment for {{ $p->user->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No internet payments yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="card-footer bg-white">{{ $payments->links() }}</div>
</div>
@endsection