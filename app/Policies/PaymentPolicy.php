<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\Payment;

class PaymentPolicy
{
    public function view(Company $company, Payment $payment): bool
    {
        return $payment->company_id === $company->id;
    }

    public function create(Company $company, Invoice $invoice): bool
    {
        return $invoice->company_id === $company->id && !$invoice->isPaid();
    }
}
