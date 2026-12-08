<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user() || $request->user()->role !== $role) {
            return $request->user()?->role === 'admin'
                ? redirect()->route('dashboard')
                : redirect()->route('portal.index');
        }

        return $next($request);
    }
}
