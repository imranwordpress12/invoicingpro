@extends('layouts.super-admin-pro')

@section('title', 'Company Payments')

@section('content')
<h4 class="ip-page-title mb-4">{{ $breadcrumbs[1]['label'] ?? 'Company Payments' }}</h4>

<div class="ip-card">
    <div class="ip-card-body">
        <form method="GET" class="row g-2 align-items-end mb-3">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="col-md-4">
                <label class="form-label small">Search:</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Reference or company..." value="{{ request('search') }}">
            </div>
            <div class="col-auto"><button type="submit" class="btn btn-sm btn-ip-primary">Filter</button></div>
        </form>

        <div class="table-responsive">
            <table class="table ip-table mb-0">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Company</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->reference_number }}</td>
                            <td>{{ $payment->company?->business_name ?? '—' }}</td>
                            <td>{{ number_format($payment->amount, 2) }} {{ $payment->currency }}</td>
                            <td>{!! $payment->status_badge !!}</td>
                            <td>{{ $payment->paid_at?->format('d/m/Y') ?? $payment->created_at->format('d/m/Y') }}</td>
                            <td>
                                <form method="POST" action="{{ route('super-admin.payments.update-status', $payment) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <select name="status" class="form-select form-select-sm d-inline-block" style="width:auto" onchange="this.form.submit()">
                                        @foreach(['pending','paid','refunded'] as $s)
                                            <option value="{{ $s }}" {{ $payment->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">There are no records to display</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $payments->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
