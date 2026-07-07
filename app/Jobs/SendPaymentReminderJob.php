<?php

namespace App\Jobs;

use App\Models\Company;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPaymentReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(NotificationService $notificationService): void
    {
        Company::whereIn('status', ['payment_due', 'grace_period'])->each(function (Company $company) use ($notificationService) {
            $notificationService->notifyPaymentReminder($company);
        });
    }
}
