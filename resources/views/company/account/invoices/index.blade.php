@extends('layouts.invoicing-pro')

@section('title', 'Subscription Invoices')

@section('content')
<h4 class="ip-page-title mb-4">Subscription Invoices</h4>
<div class="ip-card">
    <div class="ip-card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['draft', 'issued', 'paid', 'overdue', 'cancelled'] as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><button type="submit" class="btn btn-sm btn-ip-primary">Filter</button></div>
        </form>
        <div class="table-responsive">
            <table class="table ip-table mb-0">
                <thead><tr><th>Invoice #</th><th>Due Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->due_date?->format('d/m/Y') }}</td>
                            <td>${{ number_format($invoice->total, 2) }}</td>
                            <td>{!! $invoice->status_badge !!}</td>
                            <td>
                                <a href="{{ route('company.account.invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No subscription invoices</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $invoices->links() }}
    </div>
</div>
@endsection
