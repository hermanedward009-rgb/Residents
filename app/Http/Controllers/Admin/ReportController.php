<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ElectricityReportExport;
use App\Http\Controllers\Controller;
use App\Models\CleaningCompletion;
use App\Models\ElectricityPayment;
use App\Models\ElectricityRoundArchive;
use App\Models\ElectricitySetting;
use App\Models\Room;
use App\Models\User;
use App\Services\ElectricityRoundReportBuilder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function __construct(
        protected ElectricityRoundReportBuilder $roundReport,
    ) {}

    public function index()
    {
        $settings = ElectricitySetting::current();
        $byRoom = Room::with(['electricityPayments' => fn ($q) => $q->where('status', 'verified')])
            ->orderBy('number')
            ->get()
            ->map(fn ($room) => [
                'room' => $room->label,
                'total' => $room->electricityPayments->sum('amount'),
                'count' => $room->electricityPayments->count(),
            ]);

        $monthly = ElectricityPayment::where('status', 'verified')
            ->get()
            ->groupBy(fn ($p) => $p->payment_date->format('Y-m'))
            ->map(fn ($group, $month) => (object) ['month' => $month, 'total' => $group->sum('amount')])
            ->sortKeysDesc()
            ->take(12)
            ->values();

        $outstanding = collect();
        if ($settings && $settings->contribution_amount && $settings->period_end) {
            $paidRoomIds = ElectricityPayment::query()
                ->where('status', 'verified')
                ->whereBetween('payment_date', [$settings->period_start, $settings->period_end])
                ->pluck('room_id')
                ->unique();

            $outstanding = Room::query()
                ->orderBy('number')
                ->whereNotIn('id', $paidRoomIds)
                ->get();
        }

        $roundSnapshot = $this->roundReport->build($settings);
        $archivedRounds = ElectricityRoundArchive::query()->orderByDesc('round_number')->get();
        $suggestedNextRound = ElectricitySetting::nextRoundNumber();

        $registrations = User::where('role', 'resident')->latest()->take(50)->get();
        $cleaningLogs = CleaningCompletion::with('room')->latest()->take(50)->get();

        return view('admin.reports', compact(
            'byRoom',
            'monthly',
            'outstanding',
            'registrations',
            'cleaningLogs',
            'settings',
            'roundSnapshot',
            'archivedRounds',
            'suggestedNextRound',
        ));
    }

    public function electricityRoundPreview(): View
    {
        $built = $this->roundReport->build();

        return view('admin.exports.electricity-round-preview', [
            ...$this->documentViewData(),
            'all_rooms_paid' => $built['all_rooms_paid'],
            'all_residents_paid' => $built['all_residents_paid'],
            'round_status' => $built['round_status'],
            'round_active' => $built['round_active'],
        ]);
    }

    public function electricityRoundDocument(): View
    {
        return view('admin.exports.electricity-round-document', $this->documentViewData());
    }

    public function electricityRoundDownload(): Response
    {
        $pdf = Pdf::loadView('admin.exports.electricity-round-document', $this->documentViewData());

        $round = $this->roundReport->build()['round_number'];

        return $pdf->download('block-l-electricity-round-'.$round.'.pdf');
    }

    public function electricityRoundArchive(Request $request): RedirectResponse
    {
        $data = $this->roundReport->build();

        if (! $data['settings']) {
            return back()->withErrors(['round' => 'Set the current electricity period before archiving a round.']);
        }

        if (! $data['all_residents_paid']) {
            return back()->withErrors(['round' => 'All rooms must have a verified payment for this period before the round can be stored. Download the report to see outstanding rooms.']);
        }

        $roundNumber = $data['round_number'];

        if (ElectricityRoundArchive::query()->where('round_number', $roundNumber)->exists()) {
            return back()->withErrors(['round' => "Round {$roundNumber} is already archived."]);
        }

        $pdf = Pdf::loadView('admin.exports.electricity-round-document', $this->documentViewData());
        $pdfBinary = $pdf->output();

        ElectricityRoundArchive::query()->create([
            'round_number' => $roundNumber,
            'electricity_setting_id' => $data['settings']->id,
            'pdf_data' => base64_encode($pdfBinary),
            'total_collected' => $data['total_collected'],
            'resident_count' => $data['rows']->count(),
            'all_residents_paid' => true,
            'finalized_at' => now(),
            'finalized_by' => Auth::id(),
        ]);

        $nextRound = $roundNumber + 1;
        ElectricitySetting::query()->create([
            'round_number' => $nextRound,
            'contribution_amount' => $data['settings']->contribution_amount,
            'period_start' => null,
            'period_end' => null,
            'notes' => "After archiving round {$roundNumber}. Set new period dates when ready.",
            'set_by' => Auth::id(),
        ]);

        return back()->with('success', "Round {$roundNumber} report stored. Active report is now round {$nextRound} — set dates under Verify electricity.");
    }

    public function electricityRoundArchivedDownload(ElectricityRoundArchive $archive): Response
    {
        $binary = base64_decode((string) $archive->pdf_data, true);
        if ($binary === false) {
            abort(404);
        }

        $filename = 'block-l-electricity-round-'.$archive->round_number.'.pdf';

        return response($binary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function exportPdf(Request $request)
    {
        return redirect()->route('admin.reports.electricity.download');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new ElectricityReportExport, 'block-l-electricity-report.xlsx');
    }

    protected function documentViewData(): array
    {
        $built = $this->roundReport->build();

        return [
            'settings' => $built['settings'],
            'round_number' => $built['round_number'],
            'rows' => $built['rows'],
            'total_collected' => $built['total_collected'],
            'unpaid_count' => $built['unpaid_count'],
            'logo_data_uri' => $this->roundReport->logoDataUri(),
        ];
    }
}
