@extends('layouts.app')
@section('page-title', 'Electricity round report')
@section('content')
<div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
    <a href="{{ route('admin.reports') }}" class="btn btn-outline-secondary btn-sm">Back to reports</a>
    <a href="{{ route('admin.reports.electricity.download') }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-pdf"></i> Download PDF</a>
    @if($all_rooms_paid ?? $all_residents_paid ?? false)
        <form method="post" action="{{ route('admin.reports.electricity.archive') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-navy btn-sm">Store Round {{ $round_number }} archive</button>
        </form>
    @else
        <span class="small text-muted">While the round is open: view here or download (unpaid rooms show in red). Store Round when all rooms are paid.</span>
    @endif
</div>
<div class="card card-portal overflow-hidden">
    <iframe src="{{ route('admin.reports.electricity.document') }}" title="Electricity round report" class="w-100 border-0" style="min-height:900px;"></iframe>
</div>
@endsection