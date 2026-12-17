<?php

namespace Tests\Unit;

use App\Support\PwaManifest;
use Tests\TestCase;

class PwaManifestTest extends TestCase
{
    public function test_manifest_icons_use_absolute_urls(): void
    {
        $manifest = PwaManifest::document();
        $base = rtrim((string) config('app.url'), '/');

        $this->assertStringStartsWith($base, $manifest['icons'][0]['src']);
        $this->assertStringStartsWith($base, $manifest['scope']);
    }
}
