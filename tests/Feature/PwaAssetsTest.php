<?php

namespace Tests\Feature;

use Tests\TestCase;

class PwaAssetsTest extends TestCase
{
    public function test_manifest_is_available(): void
    {
        $response = $this->get('/manifest.webmanifest');

        $response->assertOk();
        $this->assertStringContainsString(
            'application/manifest+json',
            (string) $response->headers->get('content-type')
        );

        $base = rtrim((string) config('app.url'), '/');
        $response->assertJsonPath('id', $base.'/pwa/block-l-residents');
        $response->assertJsonPath('prefer_related_applications', false);
        $response->assertJsonPath('start_url', $base.'/login');
    }

    public function test_service_worker_is_available(): void
    {
        $response = $this->get('/sw.js');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/javascript; charset=UTF-8');

        $contents = file_get_contents(public_path('sw.js'));
        $this->assertStringContainsString('CACHE_VERSION', $contents);
        $this->assertStringContainsString("addEventListener('push'", $contents);
    }

    public function test_pwa_icons_are_available(): void
    {
        $this->get('/images/icon-192.png')->assertOk();
        $this->get('/images/icon-512.png')->assertOk();
        $this->get('/icons/icon-192.png')->assertOk();
    }

    public function test_login_page_includes_manifest_link(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('manifest.webmanifest', false);
        $response->assertSee('pwa-install.js', false);
    }
}
