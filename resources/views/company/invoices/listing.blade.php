@extends('layouts.invoicing-pro')

@section('title', $title)

@section('content')
<h4 class="ip-page-title mb-4">{{ $title }}</h4>

<div class="ip-card">
    <div class="ip-card-body">
        <form method="GET" class="row g-2 align-items-end mb-3">
            <div class="col-md-3">
                <label class="form-label small">Search:</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Type to search..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">From:</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">To:</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-ip-primary">Filter</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table ip-table mb-0">
                <thead>
                    <tr>
                        <th>Invoice Type</th>
                        <th>Invoice Ref</th>
                        @if($routeName === 'company.invoices.submitted')
                            <th>FBR Invoice Number</th>
                        @endif
                        <th>Buyer Business Name</th>
                        <th>Buyer NTN/CNIC</th>
                        <th>Invoice Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td>{{ ucfirst($invoice->invoice_type) }}</td>
                            <td>{{ $invoice->invoice_reference_no }}</td>
                            @if($routeName === 'company.invoices.submitted')
                                <td>{{ $invoice->fbr_invoice_number ?? '—' }}</td>
                            @endif
                            <td>{{ $invoice->buyer_business_name }}</td>
                            <td>{{ $invoice->buyer_ntn_cnic ?? '—' }}</td>
                            <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                            <td>{!! $invoice->status_badge !!}</td>
                            <td><a href="{{ route('company.invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">There are no records to display</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $invoices->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
