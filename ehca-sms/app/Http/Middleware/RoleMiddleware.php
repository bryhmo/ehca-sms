<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Checks if the authenticated user has one of the required roles.
     * Multiple roles can be pipe-separated: role:principal|super_administrator
     *
     * On failure, returns 403 Forbidden.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Flatten pipe-separated roles (e.g. "principal|super_administrator")
        $allowedRoles = [];
        foreach ($roles as $role) {
            foreach (explode('|', $role) as $r) {
                $allowedRoles[] = trim($r);
            }
        }

        foreach ($allowedRoles as $role) {
            if ($user->hasRole($role)) {
                return $next($request);
            }
        }

        // Return 403 Forbidden
        abort(403, 'Unauthorized. Required role: ' . implode(' or ', $allowedRoles));
    }
}
