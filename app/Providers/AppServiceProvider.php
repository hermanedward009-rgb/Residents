<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Password::defaults(fn () => Password::min(8));

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        Model::creating(function (User $user) {
            if ($user->email) {
                $user->email = strtolower(trim($user->email));
            }
        });

        if (config('database.default') === 'sqlite') {
            try {
                DB::statement('PRAGMA journal_mode=WAL');
            } catch (\Throwable) {
                //
            }
        }
    }
}
