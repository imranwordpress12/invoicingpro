<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Payment;
use App\Notifications\CompanyReactivatedNotification;
use App\Notifications\CompanySuspendedNotification;
use App\Notifications\InvoiceGeneratedNotification;
use App\Notifications\PaymentReminderNotification;
use App\Notifications\PaymentSuccessNotification;
use App\Notifications\TrialEndingNotification;
use App\Notifications\WelcomeNotification;

class NotificationService
{
    public function notifyWelcome(Company $company): void
    {
        try {
            $company->notify(new WelcomeNotification($company));
        } catch (\Exception $e) {
            \Log::error('Welcome notification failed: ' . $e->getMessage());
        }

        $this->createInApp(
            $company,
            'welcome',
            '🎉 Welcome to ' . config('app.name') . '!',
            'Your account has been set up successfully. Your ' . ($company->subscriptionPlan?->trial_days ?? 14) . '-day trial has started.',
            'bi-stars',
            'success',
            route('company.dashboard')
        );
    }

    public function notifyTrialEnding(Company $company, int $daysLeft): void
    {
        try {
            $company->notify(new TrialEndingNotification($company, $daysLeft));
        } catch (\Exception $e) {
            \Log::error('Trial ending notification failed: ' . $e->getMessage());
        }

        $this->createInApp(
            $company,
            'trial_ending',
            "⏰ Trial Ending in {$daysLeft} Days",
            "Your free trial ends in {$daysLeft} days. Upgrade your plan to continue using all features.",
            'bi-clock-history',
            'warning',
            route('company.subscription.index')
        );
    }

    public function notifyInvoiceGenerated(Company $company, Invoice $invoice): void
    {
        try {
            $company->notify(new InvoiceGeneratedNotification($company, $invoice));
        } catch (\Exception $e) {
            \Log::error('Invoice notification failed: ' . $e->getMessage());
        }

        $this->createInApp(
            $company,
            'invoice_generated',
            '🧾 Invoice ' . $invoice->invoice_number . ' Generated',
            'A new invoice of $' . number_format($invoice->total, 2) . ' has been generated. Due: ' . $invoice->due_date->format('M d, Y'),
            'bi-receipt',
            'primary',
            route('company.account.invoices.show', $invoice)
        );
    }

    public function notifyPaymentReminder(Company $company): void
    {
        $pendingInvoice = $company->invoices()->whereIn('status', ['issued', 'overdue'])->latest()->first();
        try {
            $company->notify(new PaymentReminderNotification($company, $pendingInvoice));
        } catch (\Exception $e) {
            \Log::error('Payment reminder failed: ' . $e->getMessage());
        }

        $this->createInApp(
            $company,
            'payment_reminder',
            '⚠️ Payment Due',
            'You have a pending payment. Please settle your invoice to avoid account suspension.',
            'bi-exclamation-triangle',
            'danger',
            route('company.payments.index')
        );
    }

    public function notifyPaymentSuccess(Company $company, Payment $payment): void
    {
        try {
            $company->notify(new PaymentSuccessNotification($company, $payment));
        } catch (\Exception $e) {
            \Log::error('Payment success notification failed: ' . $e->getMessage());
        }

        $this->createInApp(
            $company,
            'payment_success',
            '✅ Payment Successful',
            'Payment of $' . number_format($payment->amount, 2) . ' received. Thank you!',
            'bi-check-circle',
            'success',
            route('company.payments.index')
        );
    }

    public function notifyCompanySuspended(Company $company): void
    {
        try {
            $company->notify(new CompanySuspendedNotification($company));
        } catch (\Exception $e) {
            \Log::error('Suspension notification failed: ' . $e->getMessage());
        }

        $this->createInApp(
            $company,
            'suspended',
            '🚫 Account Suspended',
            'Your account has been suspended due to non-payment. Pay outstanding invoices to restore access.',
            'bi-shield-x',
            'danger',
            route('company.billing.index')
        );
    }

    public function notifyCompanyReactivated(Company $company): void
    {
        try {
            $company->notify(new CompanyReactivatedNotification($company));
        } catch (\Exception $e) {
            \Log::error('Reactivation notification failed: ' . $e->getMessage());
        }

        $this->createInApp(
            $company,
            'reactivated',
            '🎉 Account Reactivated',
            'Your account has been successfully reactivated. All features are now available.',
            'bi-shield-check',
            'success',
            route('company.dashboard')
        );
    }

    protected function createInApp(
        $notifiable,
        string $type,
        string $title,
        string $message,
        string $icon = 'bi-bell',
        string $color = 'primary',
        ?string $actionUrl = null,
        string $actionText = 'View'
    ): AppNotification {
        return AppNotification::create([
            'notifiable_type' => get_class($notifiable),
            'notifiable_id'   => $notifiable->id,
            'type'            => $type,
            'title'           => $title,
            'message'         => $message,
            'icon'            => $icon,
            'color'           => $color,
            'action_url'      => $actionUrl,
            'action_text'     => $actionText,
        ]);
    }
}
