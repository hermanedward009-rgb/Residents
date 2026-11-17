<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ElectricitySetting extends Model
{
    protected $fillable = [
        'contribution_amount', 'period_start', 'period_end', 'notes', 'set_by',
    ];

    protected function casts(): array
    {
        return [
            'contribution_amount' => 'decimal:2',
            'period_start' => 'date',
            'period_end' => 'date',
        ];
    }

    public function setter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'set_by');
    }

    public static function current(): ?self
    {
        return static::query()->latest()->first();
    }
}