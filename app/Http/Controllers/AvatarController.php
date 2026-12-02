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

        return response($avatar->data, 200, [
            'Content-Type' => $avatar->mime_type,
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
