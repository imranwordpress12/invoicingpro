@extends('layouts.company')

@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="mb-4">
    <a href="{{ route('company.invoices.index') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Back to Invoices</a>
</div>

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h4 class="mb-1">Invoice {{ $invoice->invoice_number }}</h4>
        <p class="text-muted mb-0">Issued {{ $invoice->issue_date?->format('M d, Y') }}</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        {!! $invoice->status_badge !!}
        <a href="{{ route('company.invoices.download', $invoice) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-download"></i> PDF</a>
        @unless($invoice->isPaid())
            <a href="{{ route('company.payments.create', $invoice) }}" class="btn btn-success btn-sm">Pay Now</a>
        @endunless
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h6 class="text-muted">Bill To</h6>
                <p class="mb-0"><strong>{{ auth('company')->user()->name }}</strong></p>
                <p class="mb-0">{{ auth('company')->user()->email }}</p>
                @if(auth('company')->user()->address)
                    <p class="mb-0 text-muted">{{ auth('company')->user()->address }}</p>
                @endif
            </div>
            <div class="col-md-6 text-md-end">
                <dl class="mb-0">
                    <dt class="text-muted small">Due Date</dt>
                    <dd>{{ $invoice->due_date?->format('M d, Y') }}</dd>
                    <dt class="text-muted small">Billing Period</dt>
                    <dd>{{ ucfirst($invoice->billing_period ?? '—') }}</dd>
                    @if($invoice->subscriptionPlan)
                        <dt class="text-muted small">Plan</dt>
                        <dd>{{ $invoice->subscriptionPlan->name }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        <table class="table">
            <thead class="table-light">
                <tr>
                    <th>Description</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-end">Tax ({{ $invoice->tax_rate }}%)</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        Subscription — {{ $invoice->subscriptionPlan?->name ?? 'Service' }}
                        @if($invoice->billing_period_start && $invoice->billing_period_end)
                            <br><small class="text-muted">{{ \Carbon\Carbon::parse($invoice->billing_period_start)->format('M d') }} – {{ \Carbon\Carbon::parse($invoice->billing_period_end)->format('M d, Y') }}</small>
                        @endif
                    </td>
                    <td class="text-end">${{ number_format($invoice->subtotal, 2) }}</td>
                    <td class="text-end">${{ number_format($invoice->tax_amount, 2) }}</td>
                    <td class="text-end fw-bold">${{ number_format($invoice->total, 2) }}</td>
                </tr>
            </tbody>
            <tfoot>
                @if($invoice->discount > 0)
                    <tr>
                        <td colspan="3" class="text-end">Discount</td>
                        <td class="text-end text-success">-${{ number_format($invoice->discount, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <td colspan="3" class="text-end fw-bold">Amount Due</td>
                    <td class="text-end fw-bold fs-5">${{ number_format($invoice->total, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        @if($invoice->notes)
            <div class="mt-3">
                <h6 class="text-muted">Notes</h6>
                <p class="mb-0">{{ $invoice->notes }}</p>
            </div>
        @endif

        @if($invoice->payment)
            <div class="alert alert-success mt-4 mb-0">
                <i class="bi bi-check-circle me-1"></i>
                Paid on {{ $invoice->payment->paid_at?->format('M d, Y H:i') }}
                — Ref: {{ $invoice->payment->reference_number }}
            </div>
        @endif
    </div>
</div>
@endsection
