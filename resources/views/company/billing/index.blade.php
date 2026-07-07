@extends('layouts.company')

@section('title', 'Billing')

@section('content')
<h4 class="mb-4">Billing</h4>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Current Plan</div>
                <div class="fs-5 fw-bold">{{ $company->subscriptionPlan?->name ?? '—' }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Billing Cycle</div>
                <div class="fs-5 fw-bold">{{ ucfirst($company->billing_cycle ?? '—') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Account Status</div>
                <div class="mt-1">{!! $company->status_badge !!}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Pending Invoices</strong>
        <a href="{{ route('company.invoices.index') }}" class="btn btn-sm btn-link">View all invoices</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Invoice #</th>
                    <th>Amount</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($company->invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->invoice_number }}</td>
                        <td>${{ number_format($invoice->total, 2) }}</td>
                        <td>{{ $invoice->due_date?->format('M d, Y') }}</td>
                        <td>{!! $invoice->status_badge !!}</td>
                        <td class="text-end">
                            <a href="{{ route('company.invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary">View</a>
                            @unless($invoice->isPaid())
                                <a href="{{ route('company.payments.create', $invoice) }}" class="btn btn-sm btn-success">Pay</a>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No pending invoices</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
