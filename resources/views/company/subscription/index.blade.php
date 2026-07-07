@extends('layouts.invoicing-pro')

@section('title', 'Subscription')

@section('content')
<h4 class="mb-4">Subscription</h4>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="mb-1">Current Plan: {{ $company->subscriptionPlan?->name ?? 'None' }}</h5>
                <p class="text-muted mb-0">
                    Billing: {{ ucfirst($company->billing_cycle ?? '—') }} |
                    Status: {!! $company->status_badge !!}
                </p>
                @if($company->next_billing_date)
                    <small class="text-muted">Next billing: {{ $company->next_billing_date->format('M d, Y') }}</small>
                @endif
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                @if($company->trial_ends_at && $company->isOnTrial())
                    <span class="badge bg-info fs-6">Trial ends {{ $company->trial_ends_at->format('M d, Y') }}</span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    @foreach($plans as $plan)
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100 {{ $company->subscription_plan_id === $plan->id ? 'border-primary border-2' : '' }}">
                <div class="card-header bg-white text-center py-3">
                    <h5 class="mb-0">{{ $plan->name }}</h5>
                    @if($company->subscription_plan_id === $plan->id)
                        <span class="badge bg-primary mt-1">Current Plan</span>
                    @endif
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="fs-2 fw-bold">${{ number_format($plan->monthly_price, 2) }}</span>
                        <span class="text-muted">/month</span>
                    </div>
                    <p class="text-muted small">{{ $plan->description }}</p>
                    <ul class="list-unstyled text-start small mb-4">
                        <li><i class="bi bi-check text-success me-1"></i> {{ $plan->trial_days }} day trial</li>
                        <li><i class="bi bi-check text-success me-1"></i> Users: {{ $plan->user_limit ?? 'Unlimited' }}</li>
                        <li><i class="bi bi-check text-success me-1"></i> Invoices: {{ $plan->invoice_limit ?? 'Unlimited' }}</li>
                        <li><i class="bi bi-check text-success me-1"></i> Storage: {{ $plan->storage_limit_formatted }}</li>
                    </ul>
                    @if($company->subscription_plan_id !== $plan->id)
                        <form action="{{ route('company.subscription.upgrade') }}" method="POST">
                            @csrf
                            <input type="hidden" name="subscription_plan_id" value="{{ $plan->id }}">
                            <div class="mb-2">
                                <select name="billing_cycle" class="form-select form-select-sm">
                                    <option value="monthly">Monthly — ${{ number_format($plan->monthly_price, 2) }}</option>
                                    <option value="yearly">Yearly — ${{ number_format($plan->yearly_price, 2) }}</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" data-confirm="Upgrade to {{ $plan->name }}?">Upgrade</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
