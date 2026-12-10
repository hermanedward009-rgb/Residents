@extends('layouts.app')
@section('page-title', 'Reports')
@section('page-subtitle', 'Official electricity round PDFs after each round is completed')
@section('content')
@if($archivedRounds->isEmpty())
    <div class="card card-portal">
        <div class="card-body text-center py-5">
            <i class="bi bi-file-earmark-pdf text-muted display-5 d-block mb-3"></i>
            <h2 class="h5 fw-bold mb-2">No completed rounds yet</h2>
            <p class="text-muted mb-0 small mx-auto" style="max-width: 32rem;">
                When an electricity round ends, the admin stores the official report. Completed round PDFs will appear here for everyone to view and download.
            </p>
        </div>
    </div>
@else
    <div class="card card-portal mb-4">
        <div class="card-body">
            <h2 class="h6 fw-bold mb-1">Electricity round reports</h2>
            <p class="text-muted small mb-0">These are finalized reports only. The current round in progress is not shown until the admin stores it.</p>
        </div>
    </div>
    <div class="card card-portal">
        <div class="card-header bg-white fw-bold">Stored round reports</div>
        <div class="table-responsive">
            <table class="table table-portal mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Round</th>
                        <th>Completed</th>
                        <th>Total TZS</th>
                        <th>Rooms</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($archivedRounds as $arch)
                        <tr>
                            <td>Round {{ $arch->round_number }}</td>
                            <td>{{ $arch->finalized_at->format('j M Y') }}</td>
                            <td>{{ number_format($arch->total_collected) }}</td>
                            <td>{{ $arch->resident_count }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('reports.round.view', $arch) }}" class="btn btn-sm btn-navy" target="_blank" rel="noopener"><i class="bi bi-eye me-1"></i> View</a>
                                <a href="{{ route('reports.round.download', $arch) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-download me-1"></i> PDF</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection