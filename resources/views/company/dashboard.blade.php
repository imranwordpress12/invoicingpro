@extends('layouts.invoicing-pro')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <h4 class="ip-page-title mb-0">Stats of Invoices Submitted to FBR</h4>
    <form method="GET" class="d-flex flex-wrap align-items-end gap-2">
        <div>
            <label class="form-label small mb-0">Date From</label>
            <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $stats['from'] }}">
        </div>
        <div>
            <label class="form-label small mb-0">Date To</label>
            <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $stats['to'] }}">
        </div>
        <button type="submit" class="btn btn-sm btn-ip-filter">Filter</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="stat-card-ip">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small mb-2">Total Invoices</div>
                    <div class="stat-num blue">{{ $stats['total']['count'] }}</div>
                    <div class="small text-muted mt-2">Total Amount: Rs {{ number_format($stats['total']['total_amount'], 2) }}</div>
                    <div class="small text-muted">Total Excl. ST: Rs {{ number_format($stats['total']['total_excl_st'], 2) }}</div>
                    <div class="small text-muted">Total Sales Tax: Rs {{ number_format($stats['total']['total_sales_tax'], 2) }}</div>
                </div>
                <i class="bi bi-envelope-paper fs-1 text-primary opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card-ip">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small mb-2">Total Successful Invoices</div>
                    <div class="stat-num green">{{ $stats['successful']['count'] }}</div>
                    <div class="small text-muted mt-2">Total Amount: Rs {{ number_format($stats['successful']['total_amount'], 2) }}</div>
                    <div class="small text-muted">Total Excl. ST: Rs {{ number_format($stats['successful']['total_excl_st'], 2) }}</div>
                    <div class="small text-muted">Total Sales Tax: Rs {{ number_format($stats['successful']['total_sales_tax'], 2) }}</div>
                </div>
                <i class="bi bi-check-circle-fill fs-1 text-success opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card-ip">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small mb-2">Total Failed Invoices</div>
                    <div class="stat-num red">{{ $stats['failed']['count'] }}</div>
                    <div class="small text-muted mt-2">Total Amount: Rs {{ number_format($stats['failed']['total_amount'], 2) }}</div>
                    <div class="small text-muted">Total Excl. ST: Rs {{ number_format($stats['failed']['total_excl_st'], 2) }}</div>
                    <div class="small text-muted">Total Sales Tax: Rs {{ number_format($stats['failed']['total_sales_tax'], 2) }}</div>
                </div>
                <i class="bi bi-x-circle-fill fs-1 text-danger opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="ip-card h-100">
            <div class="ip-card-header">Daily Invoice Submission Status</div>
            <div class="ip-card-body"><canvas id="statusChart" height="220"></canvas></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="ip-card h-100">
            <div class="ip-card-header">Daily Invoice Amounts (Successful vs Failed)</div>
            <div class="ip-card-body"><canvas id="amountChart" height="220"></canvas></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('statusChart'), {
    type: 'bar',
    data: {
        labels: @json($stats['daily_counts']['labels']),
        datasets: [
            { label: 'Successful', data: @json($stats['daily_counts']['successful']), backgroundColor: '#1e2a4a' },
            { label: 'Failed', data: @json($stats['daily_counts']['failed']), backgroundColor: '#93c5fd' }
        ]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
new Chart(document.getElementById('amountChart'), {
    type: 'bar',
    data: {
        labels: @json($stats['daily_amounts']['labels']),
        datasets: [
            { label: 'Successful Amount', data: @json($stats['daily_amounts']['successful']), backgroundColor: '#22c55e' },
            { label: 'Failed Amount', data: @json($stats['daily_amounts']['failed']), backgroundColor: '#ef4444' }
        ]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});
</script>
@endpush
