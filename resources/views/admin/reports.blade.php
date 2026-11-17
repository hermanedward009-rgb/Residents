@extends('layouts.app')
@section('page-title', 'Reports')
@section('content')
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('admin.reports.pdf') }}" class="btn btn-outline-danger"><i class="bi bi-file-pdf"></i> Export PDF</a>
    <a href="{{ route('admin.reports.excel') }}" class="btn btn-outline-success"><i class="bi bi-file-excel"></i> Export Excel</a>
</div>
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
            @foreach($outstanding as $u)
                <li class="list-group-item">{{ $u->name }} — {{ $u->room?->label }}</li>
            @endforeach
        </ul>
    </div>
@endif
@endsection