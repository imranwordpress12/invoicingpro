<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Str;

class InvoiceService
{
    /**
     * Generate a unique invoice number.
     */
    public function generateInvoiceNumber(): string
    {
        $year = now()->year;
        $lastInvoice = Invoice::withTrashed()
            ->where('invoice_number', 'like', "INV-{$year}-%")
            ->orderByDesc('id')
            ->first();

        $sequence = 1;
        if ($lastInvoice) {
            $parts = explode('-', $lastInvoice->invoice_number);
            $sequence = (int) end($parts) + 1;
        }

        return sprintf('INV-%s-%06d', $year, $sequence);
    }

    /**
     * Generate a billing invoice for a company.
     */
    public function generate(Company $company): Invoice
    {
        $plan = $company->subscriptionPlan;
        $cycle = $company->billing_cycle ?? 'monthly';
        $price = $cycle === 'yearly' ? $plan->yearly_price : $plan->monthly_price;
        $taxRate = (float) \App\Models\Setting::get('default_tax_rate', 0);
        $taxAmount = $price * ($taxRate / 100);
        $total = $price + $taxAmount;

        $periodStart = now()->startOfMonth()->format('Y-m-d');
        $periodEnd = $cycle === 'yearly'
            ? now()->addYear()->startOfMonth()->subDay()->format('Y-m-d')
            : now()->endOfMonth()->format('Y-m-d');

        return Invoice::create([
            'invoice_number'      => $this->generateInvoiceNumber(),
            'company_id'          => $company->id,
            'subscription_plan_id' => $plan->id,
            'subscription_id'     => $company->activeSubscription?->id,
            'status'              => 'issued',
            'billing_period'      => $cycle,
            'subtotal'            => $price,
            'tax_rate'            => $taxRate,
            'tax_amount'          => $taxAmount,
            'discount'            => 0,
            'total'               => $total,
            'currency'            => 'USD',
            'issue_date'          => now()->toDateString(),
            'due_date'            => now()->addDays(7)->toDateString(),
            'billing_period_start' => $periodStart,
            'billing_period_end'  => $periodEnd,
            'is_recurring'        => true,
        ]);
    }

    /**
     * Mark overdue invoices.
     */
    public function markOverdueInvoices(): int
    {
        $overdueInvoices = Invoice::with('company')
            ->where('status', 'issued')
            ->where('due_date', '<', now()->toDateString())
            ->get();

        foreach ($overdueInvoices as $invoice) {
            $invoice->update(['status' => 'overdue']);

            if ($invoice->company && in_array($invoice->company->status, ['active', 'trial'])) {
                $invoice->company->update([
                    'status' => 'payment_due',
                    'next_billing_date' => $invoice->due_date,
                ]);
            }
        }

        return $overdueInvoices->count();
    }
}
