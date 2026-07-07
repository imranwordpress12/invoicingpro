<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogService
{
    public function log(
        mixed $actor,
        string $action,
        mixed $entity = null,
        array $oldValues = [],
        array $newValues = [],
        string $description = '',
        ?Request $request = null
    ): AuditLog {
        $request ??= request();

        $agentData = $this->parseUserAgent($request->userAgent() ?? '');

        return AuditLog::create([
            'actor_type'  => $actor ? get_class($actor) : null,
            'actor_id'    => $actor?->id,
            'actor_name'  => $actor?->name ?? 'System',
            'actor_email' => $actor?->email ?? null,
            'entity_type' => $entity ? get_class($entity) : null,
            'entity_id'   => is_object($entity) ? $entity->id : null,
            'action'      => $action,
            'old_values'  => $oldValues ?: null,
            'new_values'  => $newValues ?: null,
            'description' => $description,
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
            'browser'     => $agentData['browser'],
            'device'      => $agentData['device'],
            'url'         => $request->fullUrl(),
            'method'      => $request->method(),
        ]);
    }

    public function logFromRequest(Request $request, mixed $actor, int $statusCode): void
    {
        $route = $request->route()?->getName() ?? $request->path();

        $this->log(
            actor: $actor,
            action: $this->inferAction($request->method(), $route),
            description: strtoupper($request->method()) . ' ' . $request->path() . ' (' . $statusCode . ')',
            request: $request
        );
    }

    protected function inferAction(string $method, string $route): string
    {
        return match ($method) {
            'POST'   => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default  => 'view',
        };
    }

    protected function parseUserAgent(string $ua): array
    {
        $browser = 'Unknown';
        $device = 'Desktop';

        if (str_contains($ua, 'Chrome') && !str_contains($ua, 'Chromium')) $browser = 'Chrome';
        elseif (str_contains($ua, 'Firefox')) $browser = 'Firefox';
        elseif (str_contains($ua, 'Safari') && !str_contains($ua, 'Chrome')) $browser = 'Safari';
        elseif (str_contains($ua, 'Edge')) $browser = 'Edge';
        elseif (str_contains($ua, 'MSIE') || str_contains($ua, 'Trident')) $browser = 'Internet Explorer';

        if (str_contains($ua, 'Mobile') || str_contains($ua, 'Android') || str_contains($ua, 'iPhone')) {
            $device = 'Mobile';
        } elseif (str_contains($ua, 'iPad') || str_contains($ua, 'Tablet')) {
            $device = 'Tablet';
        }

        return ['browser' => $browser, 'device' => $device];
    }
}
