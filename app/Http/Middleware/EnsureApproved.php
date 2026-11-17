<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isAdmin()) {
            return $next($request);
        }

        if ($user->approval_status === 'pending') {
            return redirect()->route('pending-approval');
        }

        if ($user->approval_status === 'rejected') {
            abort(403, 'Your registration was rejected. Contact the Block L administrator.');
        }

        if ($user->approval_status === 'deactivated') {
            abort(403, 'Your account has been deactivated.');
        }

        return $next($request);
    }
}