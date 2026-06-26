<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Allow admin to bypass all role checks
        if ($request->user() && $request->user()->isAdmin()) {
            return $next($request);
        }

        if (strtolower($request->user()->role ?? '') !== strtolower($role)) {
            return redirect()->route('dashboard.redirect');
        }

        return $next($request);
    }
}
