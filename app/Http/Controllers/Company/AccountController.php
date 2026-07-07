<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;

class AccountController extends Controller
{
    public function billing()
    {
        $company = auth('company')->user()->load([
            'subscriptionPlan',
            'invoices' => fn ($q) => $q->latest()->take(5),
            'payments' => fn ($q) => $q->latest()->take(5),
        ]);
        $breadcrumbs = [['label' => 'Account & Billing']];

        return view('company.account.billing', compact('company', 'breadcrumbs'));
    }
}
