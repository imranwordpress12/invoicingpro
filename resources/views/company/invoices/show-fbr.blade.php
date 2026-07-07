@extends('layouts.invoicing-pro')

@section('title', 'Invoice ' . $salesInvoice->invoice_reference_no)

@section('content')
<div class="mb-3"><a href="{{ url()->previous() }}">&larr; Back</a></div>
<div class="ip-card">
    <div class="ip-card-header d-flex justify-content-between">
        <span>{{ $salesInvoice->invoice_reference_no }}</span>
        {!! $salesInvoice->status_badge !!}
    </div>
    <div class="ip-card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h6>Buyer</h6>
                <p class="mb-0"><strong>{{ $salesInvoice->buyer_business_name }}</strong></p>
                <p class="mb-0 small">NTN: {{ $salesInvoice->buyer_ntn_cnic ?? '—' }}</p>
                <p class="mb-0 small">{{ $salesInvoice->buyer_address }}</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-0">Date: {{ $salesInvoice->invoice_date->format('d/m/Y') }}</p>
                @if($salesInvoice->fbr_invoice_number)
                    <p class="mb-0">FBR #: <strong>{{ $salesInvoice->fbr_invoice_number }}</strong></p>
                @endif
            </div>
        </div>
        <table class="table ip-table">
            <thead><tr><th>Description</th><th>Qty</th><th>Price</th><th>Excl. ST</th><th>Tax</th><th>Total</th></tr></thead>
            <tbody>
                @foreach($salesInvoice->lineItems as $line)
                    <tr>
                        <td>{{ $line->product_description }}</td>
                        <td>{{ $line->quantity }}</td>
                        <td>{{ number_format($line->price_per_unit, 2) }}</td>
                        <td>{{ number_format($line->value_sales_excl_st, 2) }}</td>
                        <td>{{ number_format($line->sales_tax, 2) }}</td>
                        <td>{{ number_format($line->total_sales_value, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="3" class="text-end">Totals (PKR)</td>
                    <td>{{ number_format($salesInvoice->total_excl_st, 2) }}</td>
                    <td>{{ number_format($salesInvoice->total_sales_tax, 2) }}</td>
                    <td>{{ number_format($salesInvoice->total_amount, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
