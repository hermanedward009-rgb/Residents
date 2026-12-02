<?php

namespace Tests\Unit;

use App\Support\ProfilePhotoProcessor;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProfilePhotoProcessorTest extends TestCase
{
    public function test_resizes_large_photo_to_portal_avatar_size(): void
    {
        if (! function_exists('imagejpeg')) {
            $this->markTestSkipped('GD imagejpeg is required.');
        }

        $source = \imagecreatetruecolor(2000, 1500);
        ob_start();
        \imagejpeg($source, null, 90);
        $bytes = ob_get_clean();
        \imagedestroy($source);

        $file = UploadedFile::fake()->createWithContent('big.jpg', $bytes, 'image/jpeg');
        $result = app(ProfilePhotoProcessor::class)->process($file);

        $this->assertSame('image/jpeg', $result['mime']);
        $this->assertGreaterThan(100, strlen($result['bytes']));
        $this->assertLessThan(strlen($bytes), strlen($result['bytes']));

        $decoded = @\imagecreatefromstring($result['bytes']);
        $this->assertNotFalse($decoded);
        $this->assertLessThanOrEqual(ProfilePhotoProcessor::MAX_EDGE, \imagesx($decoded));
        $this->assertLessThanOrEqual(ProfilePhotoProcessor::MAX_EDGE, \imagesy($decoded));
        \imagedestroy($decoded);
    }
}
