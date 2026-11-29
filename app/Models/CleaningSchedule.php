<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class CleaningSchedule extends Model
{
    public const FACILITIES = [
        'room' => 'Room / common area',
        'toilet_small' => 'Small toilet',
        'toilet_large' => 'Large toilet',
    ];

    protected $fillable = ['room_id', 'user_id', 'facility', 'day_of_week', 'notes', 'sort_order'];

    public const TOILET_FACILITIES = ['toilet_small', 'toilet_large'];

    public static function dayNames(): array
    {
        return ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function resident(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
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
        $people = $this->assignedResidents();

        if ($people->isEmpty()) {
            return 'Unassigned';
        }

        return $people->map(fn (User $u) => $u->nameWithRoomHint())->join(' & ');
    }

    /** @return Collection<int, User> */
    public function assignedResidents(): Collection
    {
        if ($this->user_id) {
            $resident = $this->relationLoaded('resident')
                ? $this->resident
                : $this->resident()->with('room')->first();

            return $resident ? collect([$resident]) : collect();
        }

        if (! $this->room_id) {
            return collect();
        }

        if ($this->relationLoaded('room') && $this->room) {
            return $this->room->activeResidents()->orderBy('name')->get();
        }

        return User::query()
            ->with('room')
            ->where('room_id', $this->room_id)
            ->where('role', 'resident')
            ->where('approval_status', 'approved')
            ->orderBy('name')
            ->get();
    }
}