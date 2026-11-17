<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    public const MAX_OCCUPANTS = 2;

    protected $fillable = ['number', 'label', 'allow_multiple_occupants', 'max_occupants'];

    protected function casts(): array
    {
        return [
            'allow_multiple_occupants' => 'boolean',
            'max_occupants' => 'integer',
        ];
    }

    public function registeredMemberNames(): string
    {
        $names = $this->users()
            ->where('role', 'resident')
            ->whereIn('approval_status', ['pending', 'approved'])
            ->orderBy('name')
            ->pluck('name');

        return $names->isEmpty() ? '' : $names->join(' & ');
    }

    public function slotsRemaining(): int
    {
        $max = $this->max_occupants ?? self::MAX_OCCUPANTS;
        $count = $this->users()
            ->where('role', 'resident')
            ->whereIn('approval_status', ['pending', 'approved'])
            ->count();

        return max(0, $max - $count);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function activeResidents(): HasMany
    {
        return $this->hasMany(User::class)
            ->where('role', 'resident')
            ->where('approval_status', 'approved');
    }

    public function cleaningSchedules(): HasMany
    {
        return $this->hasMany(CleaningSchedule::class);
    }

    public function electricityPayments(): HasMany
    {
        return $this->hasMany(ElectricityPayment::class);
    }
}