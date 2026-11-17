<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CleaningCompletion;
use App\Models\ElectricityPayment;
use App\Models\ElectricitySetting;
use App\Models\Room;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ElectricityReportExport;

class ReportController extends Controller
{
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
            $outstanding = User::with('room')
                ->where('role', 'resident')
                ->where('approval_status', 'approved')
                ->whereDoesntHave('electricityPayments', function ($q) use ($settings) {
                    $q->where('status', 'verified')
                        ->whereBetween('payment_date', [$settings->period_start, $settings->period_end]);
                })
                ->get();
        }

        $registrations = User::where('role', 'resident')->latest()->take(50)->get();
        $cleaningLogs = CleaningCompletion::with('room')->latest()->take(50)->get();

        return view('admin.reports', compact(
            'byRoom', 'monthly', 'outstanding', 'registrations', 'cleaningLogs', 'settings'
        ));
    }

    public function exportPdf(Request $request)
    {
        $data = $this->reportData();

        $pdf = Pdf::loadView('admin.exports.electricity-pdf', $data);

        return $pdf->download('block-l-electricity-report.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new ElectricityReportExport, 'block-l-electricity-report.xlsx');
    }

    protected function reportData(): array
    {
        return [
            'payments' => ElectricityPayment::with(['user', 'room'])->latest()->get(),
            'settings' => ElectricitySetting::current(),
        ];
    }
}