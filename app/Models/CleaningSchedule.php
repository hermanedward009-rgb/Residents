<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CleaningSchedule extends Model
{
    public const FACILITIES = [
        'room' => 'Room / common area',
        'toilet_small' => 'Small toilet',
        'toilet_large' => 'Large toilet',
    ];

    protected $fillable = ['room_id', 'facility', 'day_of_week', 'notes', 'sort_order'];

    public const TOILET_FACILITIES = ['toilet_small', 'toilet_large'];

    public static function dayNames(): array
    {
        return ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function dayName(): string
    {
        return Carbon::now()->startOfWeek()->addDays($this->day_of_week)->format('l');
    }

    public function facilityLabel(): string
    {
        return self::FACILITIES[$this->facility] ?? 'Area';
    }

    public function responsibleNames(): string
    {
        if (! $this->room_id) {
            return 'Unassigned';
        }

        $names = User::query()
            ->where('room_id', $this->room_id)
            ->where('role', 'resident')
            ->whereIn('approval_status', ['approved', 'pending'])
            ->orderBy('name')
            ->pluck('name');

        return $names->isEmpty() ? 'Unassigned' : $names->join(' & ');
    }
}