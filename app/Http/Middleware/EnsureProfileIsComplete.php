<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileIsComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user &&
            (empty($user->phone) || empty($user->country)) &&
            !$request->routeIs('profile.setup', 'profile.setup.update', 'logout')
        ) {
            return redirect()->route('profile.setup');
        }

        return $next($request);
    }
}
