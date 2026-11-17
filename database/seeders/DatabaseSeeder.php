<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Room::firstOrCreate(
                ['number' => $i],
                ['label' => "Room {$i}", 'allow_multiple_occupants' => false, 'max_occupants' => 2]
            );
        }

        User::firstOrCreate(
            ['email' => 'admin@blockl.local'],
            [
                'name' => 'Block L Administrator',
                'password' => 'BlockL@Admin2026!',
                'phone' => '+255700000000',
                'role' => 'admin',
                'approval_status' => 'approved',
                'approved_at' => now(),
            ]
        );
    }
}