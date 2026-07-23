<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $allowedRoles = array_map('strtoupper', $roles);

        abort_unless($request->user() && in_array(strtoupper($request->user()->role), $allowedRoles, true), 403);

        return $next($request);
    }
}
