<?php

namespace Tests\Feature;

use App\Rules\AcceptableProfilePicture;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AcceptableProfilePictureTest extends TestCase
{
    public function test_accepts_jpeg_bytes_even_when_mime_is_octet_stream(): void
    {
        $jpeg = base64_decode(
            '/9j/4AAQSkZJRgABAQEAYABgAAD/8AAEQgABAAEDAwEiAAIRAQMRAf/EABUQAQAAAAAAAAAAAAAAAAAAAAb/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIQAxAAAAGzAP/EABQQAQAAAAAAAAAAAAAAAAAAAAD/2gAIAQEAAQUCf//Z',
            true
        );
        $this->assertNotFalse($jpeg);

        $file = UploadedFile::fake()->createWithContent('photo.jpg', $jpeg, 'application/octet-stream');

        $this->assertTrue(AcceptableProfilePicture::looksLikeImage($file));
    }
}
