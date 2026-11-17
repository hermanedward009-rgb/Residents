<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Minishlink\WebPush\VAPID;

class GenerateVapidKeys extends Command
{
    protected $signature = 'portal:vapid-keys';

    protected $description = 'Print VAPID public/private keys for .env (Web Push)';

    public function handle(): int
    {
        $keys = VAPID::createVapidKeys();
        $this->line('Add to .env:');
        $this->newLine();
        $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);
        $this->line('VAPID_PRIVATE_KEY='.$keys['privateKey']);
        $this->line('VAPID_SUBJECT=mailto:hermanedward009@gmail.com');

        return self::SUCCESS;
    }
}