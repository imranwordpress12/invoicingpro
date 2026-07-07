@extends('layouts.invoicing-pro')

@section('title', 'Make Payment')

@section('content')
<div class="mb-4">
        <a href="{{ route('company.account.invoices.show', $invoice) }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Back to Invoice</a>
</div>

<h4 class="mb-4">Pay Invoice {{ $invoice->invoice_number }}</h4>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><strong>Invoice Summary</strong></div>
            <div class="card-body">
                <dl class="mb-0">
                    <dt class="text-muted small">Invoice Number</dt>
                    <dd>{{ $invoice->invoice_number }}</dd>
                    <dt class="text-muted small">Due Date</dt>
                    <dd>{{ $invoice->due_date?->format('M d, Y') }}</dd>
                    <dt class="text-muted small">Subtotal</dt>
                    <dd>${{ number_format($invoice->subtotal, 2) }}</dd>
                    <dt class="text-muted small">Tax</dt>
                    <dd>${{ number_format($invoice->tax_amount, 2) }}</dd>
                    <dt class="text-muted small">Total Due</dt>
                    <dd class="fs-4 fw-bold text-success">${{ number_format($invoice->total, 2) }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><strong>Payment Details</strong></div>
            <div class="card-body">
                <form action="{{ route('company.payments.store', $invoice) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Payment Gateway <span class="text-danger">*</span></label>
                        <select name="gateway" class="form-select @error('gateway') is-invalid @enderror" required>
                            <option value="">Select gateway...</option>
                            <option value="stripe" {{ old('gateway') === 'stripe' ? 'selected' : '' }}>Stripe</option>
                            <option value="paypal" {{ old('gateway') === 'paypal' ? 'selected' : '' }}>PayPal</option>
                            <option value="bank_transfer" {{ old('gateway') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        </select>
                        @error('gateway')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Transaction ID</label>
                        <input type="text" name="transaction_id" class="form-control @error('transaction_id') is-invalid @enderror" value="{{ old('transaction_id') }}" placeholder="Optional reference from gateway">
                        @error('transaction_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-success btn-lg" data-confirm="Process payment of ${{ number_format($invoice->total, 2) }}?">
                        <i class="bi bi-credit-card me-1"></i> Pay ${{ number_format($invoice->total, 2) }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
