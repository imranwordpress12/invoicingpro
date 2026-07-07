<?php

namespace App\Http\Middleware;

use App\Services\AuditLogService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditLoggerMiddleware
{
    public function __construct(protected AuditLogService $auditService) {}

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        // Only log mutating requests
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return;
        }

        // Don't log login/logout here (handled in controllers)
        $skipRoutes = ['login', 'logout', 'password'];
        $routeName = $request->route()?->getName() ?? '';
        foreach ($skipRoutes as $skip) {
            if (str_contains($routeName, $skip)) return;
        }

        $actor = null;
        $guard = null;

        if (auth('super_admin')->check()) {
            $actor = auth('super_admin')->user();
            $guard = 'super_admin';
        } elseif (auth('company')->check()) {
            $actor = auth('company')->user();
            $guard = 'company';
        }

        if ($actor) {
            $this->auditService->logFromRequest($request, $actor, $response->getStatusCode());
        }
    }
}
