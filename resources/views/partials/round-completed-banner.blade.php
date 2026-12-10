@if(isset($latestCompletedRound) && $latestCompletedRound)
    <div class="round-completed-banner mb-4" role="status">
        <div class="d-flex flex-wrap align-items-start gap-3">
            <div class="round-completed-banner__icon flex-shrink-0">
                <i class="bi bi-lightning-charge-fill"></i>
            </div>
            <div class="flex-grow-1">
                <div class="fw-bold mb-1">Electricity round {{ $latestCompletedRound->round_number }} is complete</div>
                <p class="small mb-2 mb-md-3 opacity-90">
                    All rooms paid · <strong>TZS {{ number_format($latestCompletedRound->total_collected) }}</strong> collected ·
                    {{ $latestCompletedRound->finalized_at->format('j M Y') }}
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('reports.round.view', $latestCompletedRound) }}" class="btn btn-sm btn-light" target="_blank" rel="noopener">
                        <i class="bi bi-eye me-1"></i> View PDF
                    </a>
                    <a href="{{ route('reports.round.download', $latestCompletedRound) }}" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-download me-1"></i> Download
                    </a>
                    <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i> Reports
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif