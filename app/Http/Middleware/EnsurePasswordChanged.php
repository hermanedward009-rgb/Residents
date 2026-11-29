<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_reset_password && ! $request->routeIs('password.force*') && ! $request->routeIs('logout')) {
            return redirect()->route('password.force.show')
                ->with('warning', 'You must set a new password before continuing.');
        }

        return $next($request);
    }
}