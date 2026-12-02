<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AvatarUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_can_store_avatar_in_database_and_serve_it(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'admin',
            'phone' => '0712345678',
            'approval_status' => 'approved',
        ]);

        $jpeg = base64_decode(
            '/9j/4AAQSkZJRgABAQEAYABgAAD/8AAEQgABAAEDAwEiAAIRAQMRAf/EABUQAQAAAAAAAAAAAAAAAAAAAAb/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIQAxAAAAGzAP/EABQQAQAAAAAAAAAAAAAAAAAAAAD/2gAIAQEAAQUCf//Z',
            true
        );
        $this->assertNotFalse($jpeg);
        $file = UploadedFile::fake()->createWithContent('avatar.jpg', $jpeg);

        $response = $this->actingAs($user)->post(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'profile_picture' => $file,
        ]);

        $response->assertRedirect();

        $user->refresh();
        $this->assertNotNull($user->avatar);
        $bytes = $user->avatar->imageBytes();
        $this->assertGreaterThan(50, strlen($bytes));

        $avatarResponse = $this->get(route('users.avatar', $user));
        $avatarResponse->assertOk();
        $avatarResponse->assertHeader('Content-Type', 'image/jpeg');
        $this->assertSame(strlen($bytes), strlen($avatarResponse->getContent()));
    }
}
