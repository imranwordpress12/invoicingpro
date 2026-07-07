<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Carbon\Carbon;
use Illuminate\Support\Str;

class BillingService
{
    public function __construct(
        protected InvoiceService $invoiceService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Create a new subscription for a company.
     */
    public function createSubscription(Company $company, SubscriptionPlan $plan, string $cycle = 'monthly'): Subscription
    {
        $price = $cycle === 'yearly' ? $plan->yearly_price : $plan->monthly_price;
        $trialEnds = $plan->trial_days > 0 ? now()->addDays($plan->trial_days) : null;
        $startsAt = now();
        $endsAt = $cycle === 'yearly' ? $startsAt->copy()->addYear() : $startsAt->copy()->addMonth();

        // Cancel old subscriptions
        $company->subscriptions()->where('status', 'active')->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        $subscription = Subscription::create([
            'company_id'           => $company->id,
            'subscription_plan_id' => $plan->id,
            'status'               => $trialEnds ? 'trial' : 'active',
            'billing_cycle'        => $cycle,
            'price'                => $price,
            'currency'             => 'USD',
            'trial_ends_at'        => $trialEnds,
            'starts_at'            => $startsAt,
            'ends_at'              => $endsAt,
        ]);

        // Update company
        $company->update([
            'subscription_plan_id'  => $plan->id,
            'billing_cycle'         => $cycle,
            'status'                => $trialEnds ? 'trial' : 'active',
            'trial_ends_at'         => $trialEnds,
            'subscription_starts_at' => $startsAt,
            'subscription_ends_at'  => $endsAt,
            'next_billing_date'     => $trialEnds ?? $endsAt,
        ]);

        return $subscription;
    }

    /**
     * Generate invoice for a company's current subscription.
     */
    public function generateInvoice(Company $company): ?Invoice
    {
        if (!$company->subscriptionPlan) return null;

        return $this->invoiceService->generate($company);
    }

    /**
     * Process payment for an invoice.
     */
    public function processPayment(Invoice $invoice, array $data): Payment
    {
        $payment = Payment::create([
            'company_id'          => $invoice->company_id,
            'invoice_id'          => $invoice->id,
            'subscription_plan_id' => $invoice->subscription_plan_id,
            'reference_number'    => 'PAY-' . strtoupper(Str::random(10)),
            'status'              => 'paid',
            'amount'              => $invoice->total,
            'tax'                 => $invoice->tax_amount,
            'currency'            => $invoice->currency,
            'payment_gateway'     => $data['gateway'] ?? 'manual',
            'transaction_id'      => $data['transaction_id'] ?? null,
            'paid_at'             => now(),
        ]);

        // Mark invoice as paid
        $invoice->update(['status' => 'paid', 'paid_at' => now()]);

        // Reactivate company if suspended
        $company = $invoice->company;
        if (in_array($company->status, ['suspended', 'payment_due', 'grace_period'])) {
            $this->reactivateCompany($company);
        }

        // Send payment success notification
        $this->notificationService->notifyPaymentSuccess($company, $payment);

        return $payment;
    }

    /**
     * Suspend a company due to non-payment.
     */
    public function suspendCompany(Company $company, string $reason = 'Non-payment'): void
    {
        $company->update([
            'status'            => 'suspended',
            'suspended_at'      => now(),
            'suspension_reason' => $reason,
        ]);

        $this->notificationService->notifyCompanySuspended($company);
    }

    /**
     * Reactivate a suspended company after payment.
     */
    public function reactivateCompany(Company $company): void
    {
        $plan = $company->subscriptionPlan;
        $cycle = $company->billing_cycle;
        $endsAt = $cycle === 'yearly' ? now()->addYear() : now()->addMonth();

        $company->update([
            'status'                => 'active',
            'suspended_at'          => null,
            'suspension_reason'     => null,
            'subscription_ends_at'  => $endsAt,
            'next_billing_date'     => $endsAt,
        ]);

        $this->notificationService->notifyCompanyReactivated($company);
    }

    /**
     * Move company to grace period.
     */
    public function moveToGracePeriod(Company $company): void
    {
        $company->update(['status' => 'grace_period']);
        $this->notificationService->notifyPaymentReminder($company);
    }
}
