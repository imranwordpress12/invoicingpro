<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Company;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::with('actor')
            ->where(function ($q) {
                $q->where('entity_type', Company::class)
                    ->orWhere('actor_type', Company::class);
            })
            ->when($request->search, fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('action', 'like', "%{$request->search}%")
                    ->orWhere('actor_email', 'like', "%{$request->search}%")
                    ->orWhere('description', 'like', "%{$request->search}%");
            }))
            ->latest()
            ->paginate(20);

        $breadcrumbs = [['label' => 'Audit Logs']];

        return view('super-admin.audit-logs.index', compact('logs', 'breadcrumbs'));
    }
}
