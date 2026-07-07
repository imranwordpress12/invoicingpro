<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;

class BillingController extends Controller
{
    public function index()
    {
        $company = auth('company')->user()->load(['subscriptionPlan', 'invoices' => fn ($q) => $q->pending()->latest()]);

        return view('company.billing.index', compact('company'));
    }
}
