<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CompanySuspendedMiddleware
{
    protected array $allowedRoutes = [
        'company.dashboard',
        'company.profile.*',
        'company.account.*',
        'company.subscription.*',
        'company.payments.*',
        'company.notifications.*',
        'company.compliance',
        'company.settings.*',
        'company.logout',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $company = auth('company')->user();

        if ($company && $company->isSuspended()) {
            $currentRoute = $request->route()?->getName();

            foreach ($this->allowedRoutes as $pattern) {
                if (fnmatch($pattern, $currentRoute)) {
                    return $next($request);
                }
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Your account has been suspended. Please clear outstanding invoices to restore access.',
                ], 403);
            }

            return redirect()->route('company.account.billing')
                ->with('warning', 'Your account is suspended. Please pay your outstanding invoices to restore full access.');
        }

        return $next($request);
    }
}
