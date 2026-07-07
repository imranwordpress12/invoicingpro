<?php

namespace App\Jobs;

use App\Models\Company;
use App\Services\BillingService;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateMonthlyInvoicesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function handle(BillingService $billingService, NotificationService $notificationService): void
    {
        Log::info('GenerateMonthlyInvoicesJob: Starting invoice generation.');

        $companies = Company::whereIn('status', ['active'])
            ->where('next_billing_date', '<=', now())
            ->with('subscriptionPlan')
            ->get();

        $count = 0;
        foreach ($companies as $company) {
            try {
                $invoice = $billingService->generateInvoice($company);
                if ($invoice) {
                    $notificationService->notifyInvoiceGenerated($company, $invoice);

                    // Update next billing date
                    $nextDate = $company->billing_cycle === 'yearly'
                        ? now()->addYear()
                        : now()->addMonth();

                    $company->update(['next_billing_date' => $nextDate]);
                    $count++;
                }
            } catch (\Exception $e) {
                Log::error("GenerateMonthlyInvoicesJob: Failed for company #{$company->id}: " . $e->getMessage());
            }
        }

        Log::info("GenerateMonthlyInvoicesJob: Generated {$count} invoices.");
    }
}
