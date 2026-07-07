<?php

namespace App\Jobs;

use App\Models\Company;
use App\Services\BillingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SuspendOverdueCompaniesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /** Grace period in days before suspension */
    protected int $graceDays = 7;

    public function handle(BillingService $billingService): void
    {
        // Suspend companies in grace_period past grace days
        $companies = Company::where('status', 'grace_period')
            ->where('next_billing_date', '<', now()->subDays($this->graceDays))
            ->get();

        foreach ($companies as $company) {
            try {
                $billingService->suspendCompany($company, 'Payment not received after grace period.');
                Log::info("Suspended company #{$company->id} ({$company->name}) after grace period.");
            } catch (\Exception $e) {
                Log::error("Failed to suspend company #{$company->id}: " . $e->getMessage());
            }
        }

        // Also move payment_due → grace_period companies that are 1 day past due
        $dueCompanies = Company::where('status', 'payment_due')
            ->where('next_billing_date', '<', now()->subDay())
            ->get();

        foreach ($dueCompanies as $company) {
            try {
                $billingService->moveToGracePeriod($company);
                Log::info("Moved company #{$company->id} to grace period.");
            } catch (\Exception $e) {
                Log::error("Failed grace period move for #{$company->id}: " . $e->getMessage());
            }
        }
    }
}
