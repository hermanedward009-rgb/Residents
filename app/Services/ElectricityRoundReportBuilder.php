<?php

namespace App\Services;

use App\Models\ElectricityPayment;
use App\Models\ElectricityRoundArchive;
use App\Models\ElectricitySetting;
use App\Models\Room;
use Illuminate\Support\Collection;

class ElectricityRoundReportBuilder
{
    /**
     * @return array{
     *     settings: ?ElectricitySetting,
     *     round_number: int,
     *     rows: Collection<int, object>,
     *     total_collected: float,
     *     all_rooms_paid: bool,
     *     all_residents_paid: bool,
     *     unpaid_count: int,
     *     round_status: string,
     *     round_active: bool
     * }
     */
    public function build(?ElectricitySetting $settings = null): array
    {
        $settings = $settings ?? ElectricitySetting::current();

        $roundNumber = (int) ($settings?->round_number ?? 1);

        $rooms = Room::query()
            ->orderBy('number')
            ->get();

        $paymentByRoomId = $this->verifiedPaymentsByRoomForRound($roundNumber);

        $rows = $rooms->map(function (Room $room) use ($paymentByRoomId) {
            /** @var ElectricityPayment|null $payment */
            $payment = $paymentByRoomId->get($room->id);
            $paid = $payment !== null;

            return (object) [
                'room_id' => $room->id,
                'submitted_by' => $paid ? ($payment->user?->name ?? '—') : '—',
                'room' => $room->label,
                'amount' => $paid ? (float) $payment->amount : null,
                'date' => $paid ? $payment->payment_date : null,
                'method' => $paid ? $payment->payment_method : '—',
                'status' => $paid ? 'Paid' : 'Not paid',
                'unpaid' => ! $paid,
            ];
        });

        $totalCollected = $rows->sum(fn ($r) => $r->amount ?? 0);
        $unpaidCount = $rows->where('unpaid', true)->count();
        $allRoomsPaid = $unpaidCount === 0 && $rows->isNotEmpty();
        $roundStatus = $allRoomsPaid ? 'Complete' : 'In progress';

        return [
            'settings' => $settings,
            'round_number' => $roundNumber,
            'rows' => $rows,
            'total_collected' => $totalCollected,
            'all_rooms_paid' => $allRoomsPaid,
            'all_residents_paid' => $allRoomsPaid,
            'unpaid_count' => $unpaidCount,
            'round_status' => $roundStatus,
            'round_active' => ! $allRoomsPaid,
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

    /**
     * Latest verified payment per room for the active round (same data source as Verify electricity).
     *
     * @return Collection<int|string, ElectricityPayment>
     */
    protected function verifiedPaymentsByRoomForRound(int $roundNumber): Collection
    {
        $query = ElectricityPayment::query()
            ->with('user')
            ->where('status', 'verified');

        $lastArchive = ElectricityRoundArchive::query()
            ->orderByDesc('round_number')
            ->first();

        if ($lastArchive !== null && $roundNumber > (int) $lastArchive->round_number) {
            $cutoff = $lastArchive->finalized_at;
            $query->where(function ($inner) use ($cutoff) {
                $inner->where('verified_at', '>=', $cutoff)
                    ->orWhere(function ($fallback) use ($cutoff) {
                        $fallback->whereNull('verified_at')
                            ->where('payment_date', '>=', $cutoff->toDateString());
                    });
            });
        }

        return $query
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->get()
            ->unique('room_id')
            ->keyBy('room_id');
    }
}
