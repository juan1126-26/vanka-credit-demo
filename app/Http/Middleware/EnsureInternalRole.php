<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInternalRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->canAccessInternalConsole()) {
            abort(403);
        }

        return $next($request);
    }
}
