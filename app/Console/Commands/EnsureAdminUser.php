<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class EnsureAdminUser extends Command
{
    protected $signature = 'portal:ensure-admin';

    protected $description = 'Ensure Block L administrator account exists with a working password';

    public function handle(): int
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@blockl.local'],
            [
                'name' => 'Block L Administrator',
                'phone' => '+255700000000',
                'role' => 'admin',
                'approval_status' => 'approved',
                'approved_at' => now(),
                'password' => 'BlockL@Admin2026!',
            ]
        );

        // Force password refresh so the hashed cast stores a verified hash.
        $admin->password = 'BlockL@Admin2026!';
        $admin->save();

        $this->info('Administrator ready: admin@blockl.local / BlockL@Admin2026!');
        $this->warn('Change this password after you sign in.');

        return self::SUCCESS;
    }
}