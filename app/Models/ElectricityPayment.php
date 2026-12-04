<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ElectricityPayment extends Model
{
    protected $fillable = [
        'user_id', 'room_id', 'amount', 'payment_date', 'payment_method',
        'transaction_reference', 'meter_token', 'receipt_path', 'receipt_mime_type', 'receipt_data',
        'status', 'admin_notes',
        'verified_by', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function receiptUrl(): ?string
    {
        if ($this->receipt_data || $this->receipt_path) {
            return route('electricity.receipt', $this);
        }

        return null;
    }
}
