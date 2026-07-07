@extends('layouts.invoicing-pro')

@section('title', 'Account & Billing')

@section('content')
<h4 class="ip-page-title mb-4">Account & Billing</h4>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card-ip">
            <div class="text-muted small">Current Plan</div>
            <div class="fs-4 fw-bold">{{ $company->subscriptionPlan?->name ?? '—' }}</div>
            <div class="small text-muted">{{ ucfirst($company->status) }} · {{ ucfirst($company->billing_cycle ?? 'monthly') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card-ip">
            <div class="text-muted small">Next Billing</div>
            <div class="fs-5 fw-bold">{{ $company->next_billing_date?->format('d M Y') ?? '—' }}</div>
            <a href="{{ route('company.subscription.index') }}" class="small">Manage subscription</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card-ip">
            <div class="text-muted small">Account</div>
            <a href="{{ route('company.profile.edit') }}" class="btn btn-sm btn-outline-primary mt-2">Edit Profile</a>
            <a href="{{ route('company.payments.index') }}" class="btn btn-sm btn-outline-secondary mt-2">Payment History</a>
        </div>
    </div>
</div>

<div class="ip-card">
    <div class="ip-card-header">Recent Subscription Invoices</div>
    <div class="table-responsive">
        <table class="table ip-table mb-0">
            <thead><tr><th>Invoice #</th><th>Due</th><th>Amount</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($company->invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->invoice_number }}</td>
                        <td>{{ $invoice->due_date?->format('d/m/Y') }}</td>
                        <td>${{ number_format($invoice->total, 2) }}</td>
                        <td>{!! $invoice->status_badge !!}</td>
                        <td><a href="{{ route('company.account.invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No subscription invoices</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="ip-card-body border-top">
        <a href="{{ route('company.account.invoices.index') }}">View all subscription invoices →</a>
    </div>
</div>
@endsection
