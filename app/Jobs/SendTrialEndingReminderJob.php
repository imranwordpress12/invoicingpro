<?php

namespace App\Jobs;

use App\Models\Company;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendTrialEndingReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function handle(NotificationService $notificationService): void
    {
        $reminderDays = [7, 3, 1];

        foreach ($reminderDays as $days) {
            $companies = Company::where('status', 'trial')
                ->whereBetween('trial_ends_at', [
                    now()->addDays($days)->startOfDay(),
                    now()->addDays($days)->endOfDay(),
                ])
                ->get();

            foreach ($companies as $company) {
                try {
                    $notificationService->notifyTrialEnding($company, $days);
                    Log::info("Sent trial ending reminder ({$days} days) to company #{$company->id}");
                } catch (\Exception $e) {
                    Log::error("Failed trial reminder for #{$company->id}: " . $e->getMessage());
                }
            }
        }
    }
}
