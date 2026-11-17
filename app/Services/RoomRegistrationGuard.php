<?php

namespace App\Services;

use App\Models\Room;
use App\Models\User;

class RoomRegistrationGuard
{
    public function canRegisterForRoom(Room $room): bool
    {
        return $this->activeCount($room) < ($room->max_occupants ?? Room::MAX_OCCUPANTS);
    }

    public function activeCount(Room $room): int
    {
        return User::query()
            ->where('room_id', $room->id)
            ->where('role', 'resident')
            ->whereIn('approval_status', ['pending', 'approved'])
            ->count();
    }

    public function remainingSlots(Room $room): int
    {
        return max(0, ($room->max_occupants ?? Room::MAX_OCCUPANTS) - $this->activeCount($room));
    }
}