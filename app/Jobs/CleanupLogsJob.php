<?php

namespace App\Jobs;

use App\Models\AuditLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CleanupLogsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        // Delete audit logs older than 90 days
        $deleted = AuditLog::where('created_at', '<', now()->subDays(90))->delete();
        Log::info("CleanupLogsJob: Deleted {$deleted} old audit log entries.");

        // Clean old app notifications older than 30 days (read ones)
        $deletedNotifications = \App\Models\AppNotification::whereNotNull('read_at')
            ->where('created_at', '<', now()->subDays(30))
            ->delete();
        Log::info("CleanupLogsJob: Deleted {$deletedNotifications} old read notifications.");
    }
}
