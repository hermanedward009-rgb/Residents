<?php

namespace App\Services;

use App\Models\PushSubscription;
use App\Models\User;
use App\Notifications\PortalAlert;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class PortalNotifier
{
    public function notifyApprovedResidents(string $title, string $message, ?string $url = null, string $icon = 'bell'): void
    {
        $recipients = User::query()
            ->where(function ($q) {
                $q->where('role', 'admin')
                    ->orWhere('approval_status', 'approved');
            })
            ->where('approval_status', '!=', 'deactivated')
            ->get();

        foreach ($recipients as $user) {
            $user->notify(new PortalAlert($title, $message, $icon, $url));
        }

        $this->sendWebPush($title, $message, $url);
    }

    public function notifyUser(User $user, string $title, string $message, ?string $url = null, string $icon = 'bell'): void
    {
        $user->notify(new PortalAlert($title, $message, $icon, $url));
        $this->sendWebPushToUser($user, $title, $message, $url);
    }

    /**
     * @param  iterable<int, User>  $users
     */
    public function notifyUsers(iterable $users, string $title, string $message, ?string $url = null, string $icon = 'bell'): void
    {
        foreach ($users as $user) {
            if (! $user instanceof User) {
                continue;
            }

            $this->notifyUser($user, $title, $message, $url, $icon);
        }
    }

    public function notifyAdmins(string $title, string $message, ?string $url = null): void
    {
        $admins = User::query()->where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new PortalAlert($title, $message, 'shield', $url));
        }
        $this->sendWebPush($title, $message, $url, onlyAdmins: true);
    }

    protected function sendWebPush(string $title, string $body, ?string $url = null, bool $onlyAdmins = false): void
    {
        $publicKey = config('webpush.vapid.public_key');
        $privateKey = config('webpush.vapid.private_key');

        if (! $publicKey || ! $privateKey) {
            return;
        }

        $query = PushSubscription::query()->with('user');
        if ($onlyAdmins) {
            $query->whereHas('user', fn ($q) => $q->where('role', 'admin'));
        }

        $subscriptions = $query->get();
        if ($subscriptions->isEmpty()) {
            return;
        }

        try {
            $webPush = new WebPush([
                'VAPID' => [
                    'subject' => config('app.url'),
                    'publicKey' => $publicKey,
                    'privateKey' => $privateKey,
                ],
            ]);

            $payload = json_encode($this->pushPayload($title, $body, $url));

            foreach ($subscriptions as $sub) {
                $webPush->queueNotification(
                    Subscription::create([
                        'endpoint' => $sub->endpoint,
                        'publicKey' => $sub->public_key,
                        'authToken' => $sub->auth_token,
                        'contentEncoding' => $sub->content_encoding ?? 'aesgcm',
                    ]),
                    $payload
                );
            }

            foreach ($webPush->flush() as $report) {
                if (! $report->isSuccess()) {
                    Log::warning('Web push failed: '.$report->getReason());
                }
            }
        } catch (\Throwable $e) {
            Log::error('Web push error: '.$e->getMessage());
        }
    }

    protected function sendWebPushToUser(User $user, string $title, string $body, ?string $url = null): void
    {
        $publicKey = config('webpush.vapid.public_key');
        $privateKey = config('webpush.vapid.private_key');

        if (! $publicKey || ! $privateKey) {
            return;
        }

        $subscriptions = $user->pushSubscriptions;
        if ($subscriptions->isEmpty()) {
            return;
        }

        try {
            $webPush = new WebPush([
                'VAPID' => [
                    'subject' => config('app.url'),
                    'publicKey' => $publicKey,
                    'privateKey' => $privateKey,
                ],
            ]);

            $payload = json_encode($this->pushPayload($title, $body, $url));

            foreach ($subscriptions as $sub) {
                $webPush->queueNotification(
                    Subscription::create([
                        'endpoint' => $sub->endpoint,
                        'publicKey' => $sub->public_key,
                        'authToken' => $sub->auth_token,
                        'contentEncoding' => $sub->content_encoding ?? 'aesgcm',
                    ]),
                    $payload
                );
            }

            $webPush->flush();
        } catch (\Throwable $e) {
            Log::error('Web push user error: '.$e->getMessage());
        }
    }

    /**
     * @return array{title: string, body: string, url: string, tag: string}
     */
    protected function pushPayload(string $title, string $body, ?string $url): array
    {
        $target = $url ?? route('dashboard');
        if (! str_starts_with($target, 'http')) {
            $target = url($target);
        }

        return [
            'title' => $title,
            'body' => $body,
            'url' => $target,
            'tag' => 'blockl-'.Str::uuid()->toString(),
        ];
    }
}
