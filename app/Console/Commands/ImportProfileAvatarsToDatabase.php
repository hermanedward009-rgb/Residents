<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ImportProfileAvatarsToDatabase extends Command
{
    protected $signature = 'portal:import-avatars';

    protected $description = 'Copy legacy disk profile pictures into Postgres so they survive Render redeploys';

    public function handle(): int
    {
        $imported = 0;

        User::query()
            ->whereNotNull('profile_picture')
            ->whereDoesntHave('avatar')
            ->each(function (User $user) use (&$imported): void {
                if (! Storage::disk('public')->exists($user->profile_picture)) {
                    return;
                }

                $contents = Storage::disk('public')->get($user->profile_picture);
                if ($contents === null || $contents === '') {
                    return;
                }

                $mime = match (strtolower(pathinfo($user->profile_picture, PATHINFO_EXTENSION))) {
                    'png' => 'image/png',
                    'gif' => 'image/gif',
                    'webp' => 'image/webp',
                    default => 'image/jpeg',
                };

                $user->avatar()->create([
                    'mime_type' => $mime,
                    'data' => base64_encode($contents),
                ]);

                Storage::disk('public')->delete($user->profile_picture);
                $user->forceFill(['profile_picture' => null])->saveQuietly();
                $imported++;
            });

        if ($imported > 0) {
            $this->info("Imported {$imported} profile photo(s) into the database.");
        }

        return self::SUCCESS;
    }
}
