@extends('layouts.invoicing-pro')

@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="mb-3"><a href="{{ route('company.account.invoices.index') }}">&larr; Back</a></div>
<div class="ip-card">
    <div class="ip-card-body">
        <div class="d-flex justify-content-between mb-3">
            <h4 class="ip-page-title mb-0">{{ $invoice->invoice_number }}</h4>
            <div>{!! $invoice->status_badge !!}</div>
        </div>
        <p>Total: <strong>${{ number_format($invoice->total, 2) }}</strong> — Due {{ $invoice->due_date?->format('d/m/Y') }}</p>
        <a href="{{ route('company.account.invoices.download', $invoice) }}" class="btn btn-sm btn-outline-secondary">Download PDF</a>
        @unless($invoice->isPaid())
            <a href="{{ route('company.payments.create', $invoice) }}" class="btn btn-sm btn-success ms-2">Pay Now</a>
        @endunless
    </div>
</div>
@endsection
