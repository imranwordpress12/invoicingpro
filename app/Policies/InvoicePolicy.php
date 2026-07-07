<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\Invoice;

class InvoicePolicy
{
    public function view(Company $company, Invoice $invoice): bool
    {
        return $invoice->company_id === $company->id;
    }

    public function download(Company $company, Invoice $invoice): bool
    {
        return $invoice->company_id === $company->id;
    }
}
