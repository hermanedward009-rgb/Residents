<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ElectricityRoundArchive extends Model
{
    protected $fillable = [
        'round_number',
        'electricity_setting_id',
        'pdf_data',
        'total_collected',
        'resident_count',
        'all_residents_paid',
        'finalized_at',
        'finalized_by',
    ];

    protected function casts(): array
    {
        return [
            'total_collected' => 'decimal:2',
            'all_residents_paid' => 'boolean',
            'finalized_at' => 'datetime',
        ];
    }

    public function setting(): BelongsTo
    {
        return $this->belongsTo(ElectricitySetting::class, 'electricity_setting_id');
    }

    public function finalizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'finalized_by');
    }
}
