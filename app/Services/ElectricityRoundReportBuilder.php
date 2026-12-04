<?php

namespace App\Services;

use App\Models\ElectricityPayment;
use App\Models\ElectricitySetting;
use App\Models\User;
use Illuminate\Support\Collection;

class ElectricityRoundReportBuilder
{
    /**
     * @return array{
     *     settings: ?ElectricitySetting,
     *     round_number: int,
     *     rows: Collection<int, object>,
     *     total_collected: float,
     *     all_residents_paid: bool,
     *     unpaid_count: int,
     *     round_active: bool
     * }
     */
    public function build(?ElectricitySetting $settings = null): array
    {
        $settings = $settings ?? ElectricitySetting::current();

        $roundNumber = (int) ($settings?->round_number ?? 1);

        $residents = User::query()
            ->with('room')
            ->join('rooms', 'users.room_id', '=', 'rooms.id')
            ->where('users.role', 'resident')
            ->where('users.approval_status', 'approved')
            ->whereNotNull('users.room_id')
            ->orderBy('rooms.number')
            ->select('users.*')
            ->get();

        $rows = $residents->map(function (User $resident) use ($settings) {
            $payment = null;
            if ($settings?->period_start && $settings?->period_end) {
                $payment = ElectricityPayment::query()
                    ->where('user_id', $resident->id)
                    ->where('status', 'verified')
                    ->whereBetween('payment_date', [$settings->period_start, $settings->period_end])
                    ->latest('payment_date')
                    ->first();
            }

            $paid = $payment !== null;

            return (object) [
                'resident' => $resident->name,
                'room' => $resident->room?->label ?? '—',
                'amount' => $paid ? (float) $payment->amount : null,
                'date' => $paid ? $payment->payment_date : null,
                'method' => $paid ? $payment->payment_method : '—',
                'status' => $paid ? 'Paid' : 'Not paid',
                'unpaid' => ! $paid,
            ];
        });

        $totalCollected = $rows->sum(fn ($r) => $r->amount ?? 0);
        $unpaidCount = $rows->where('unpaid', true)->count();
        $allPaid = $unpaidCount === 0 && $rows->isNotEmpty();

        $roundActive = $settings && ($settings->period_end === null || $settings->period_end->endOfDay()->isFuture());

        return [
            'settings' => $settings,
            'round_number' => $roundNumber,
            'rows' => $rows,
            'total_collected' => $totalCollected,
            'all_residents_paid' => $allPaid,
            'unpaid_count' => $unpaidCount,
            'round_active' => $roundActive,
        ];
    }

    public function logoDataUri(): string
    {
        foreach (['block-l-logo.jpg', 'block-l-logo.png'] as $filename) {
            $path = public_path('images/'.$filename);
            if (! is_file($path)) {
                continue;
            }

            $mime = mime_content_type($path) ?: 'image/jpeg';
            $data = base64_encode((string) file_get_contents($path));

            return "data:{$mime};base64,{$data}";
        }

        return '';
    }
}
