<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Services\BillingService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function __construct(protected BillingService $billingService) {}

    public function index()
    {
        $company = auth('company')->user()->load(['subscriptionPlan', 'activeSubscription']);
        $plans = SubscriptionPlan::active()->where('is_custom', false)->orderBy('sort_order')->get();

        return view('company.subscription.index', compact('company', 'plans'));
    }

    public function upgrade(Request $request)
    {
        $data = $request->validate([
            'subscription_plan_id' => ['required', 'exists:subscription_plans,id'],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
        ]);

        $company = auth('company')->user();
        $plan = SubscriptionPlan::findOrFail($data['subscription_plan_id']);

        $this->billingService->createSubscription($company, $plan, $data['billing_cycle']);

        return back()->with('success', 'Subscription updated successfully.');
    }
}
