<?php

namespace App\Support;

class PwaManifest
{
    /**
     * @return array<string, mixed>
     */
    public static function document(): array
    {
        $base = rtrim((string) config('app.url'), '/');

        return [
            'id' => $base.'/pwa/block-l-residents',
            'name' => 'Block L Residents',
            'short_name' => 'Block L',
            'description' => 'Block L Residents Portal — electricity, cleaning, chat, and community updates.',
            'start_url' => $base.'/login',
            'scope' => $base.'/',
            'display' => 'standalone',
            'display_override' => ['standalone', 'browser'],
            'orientation' => 'portrait-primary',
            'background_color' => '#e8eef6',
            'theme_color' => '#0f2744',
            'lang' => 'en',
            'dir' => 'ltr',
            'categories' => ['lifestyle', 'utilities'],
            'prefer_related_applications' => false,
            'icons' => [
                [
                    'src' => $base.'/images/icon-192.png',
                    'sizes' => '192x192',
                    'type' => 'image/png',
                    'purpose' => 'any',
                ],
                [
                    'src' => $base.'/images/icon-512.png',
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'any',
                ],
                [
                    'src' => $base.'/images/icon-512.png',
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'maskable',
                ],
            ],
        ];
    }
}
