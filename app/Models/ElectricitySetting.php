<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ElectricitySetting extends Model
{
    protected $fillable = [
        'round_number', 'contribution_amount', 'period_start', 'period_end', 'notes', 'set_by',
    ];

    public static function nextRoundNumber(): int
    {
        $maxSettings = (int) static::query()->max('round_number');
        $maxArchives = (int) ElectricityRoundArchive::query()->max('round_number');

        return max($maxSettings, $maxArchives, 0) + 1;
    }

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

    public function archives(): HasMany
    {
        return $this->hasMany(ElectricityRoundArchive::class, 'electricity_setting_id');
    }

    public static function current(): ?self
    {
        return static::query()->latest()->first();
    }
}
