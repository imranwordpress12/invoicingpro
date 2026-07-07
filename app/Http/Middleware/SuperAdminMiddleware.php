<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth('super_admin')->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('super-admin.login')
                ->with('error', 'Please login to access the Super Admin panel.');
        }

        if (!auth('super_admin')->user()->is_active) {
            auth('super_admin')->logout();
            return redirect()->route('super-admin.login')
                ->with('error', 'Your account has been deactivated.');
        }

        return $next($request);
    }
}
