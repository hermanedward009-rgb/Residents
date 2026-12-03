<?php

namespace App\Http\Controllers;

use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class AvatarController extends Controller
{
    public function show(User $user): Response
    {
        $avatar = $user->avatar()->first();

        if (! $avatar) {
            abort(404);
        }

        $bytes = $avatar->imageBytes();
        if ($bytes === '') {
            abort(404);
        }

        $etag = '"'.md5($bytes).'"';

        return response($bytes, 200, [
            'Content-Type' => $avatar->mime_type ?: 'image/jpeg',
            'Cache-Control' => 'public, max-age=300, must-revalidate',
            'ETag' => $etag,
        ]);
    }
}
