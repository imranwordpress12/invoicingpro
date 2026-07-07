@extends('layouts.super-admin-pro')

@section('title', 'Dashboard')

@section('content')
<h4 class="ip-page-title mb-4">Super Admin Dashboard</h4>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg">
        <div class="stat-card-ip">
            <div class="text-muted small mb-2">Total Companies</div>
            <div class="stat-num blue">{{ $stats['companies'] }}</div>
            <div class="small text-muted mt-2">{{ $stats['active_companies'] }} active</div>
        </div>
    </div>
    <div class="col-md-4 col-lg">
        <div class="stat-card-ip">
            <div class="text-muted small mb-2">Pending Payments</div>
            <div class="stat-num orange">{{ $stats['pending_payments'] }}</div>
        </div>
    </div>
    <div class="col-md-4 col-lg">
        <div class="stat-card-ip">
            <div class="text-muted small mb-2">Paid Payments</div>
            <div class="stat-num green">{{ $stats['paid_payments'] }}</div>
        </div>
    </div>
    <div class="col-md-4 col-lg">
        <div class="stat-card-ip">
            <div class="text-muted small mb-2">Refunded Payments</div>
            <div class="stat-num red">{{ $stats['refunded_payments'] }}</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="ip-card h-100">
            <div class="ip-card-header">Recent Companies</div>
            <div class="table-responsive">
                <table class="table ip-table mb-0">
                    <thead><tr><th>Company</th><th>Email</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($recentCompanies as $company)
                            <tr>
                                <td>{{ $company->business_name ?? $company->name }}</td>
                                <td>{{ $company->email }}</td>
                                <td>{!! $company->status_badge !!}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">No companies yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="ip-card h-100">
            <div class="ip-card-header">Recent Payments</div>
            <div class="table-responsive">
                <table class="table ip-table mb-0">
                    <thead><tr><th>Reference</th><th>Company</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($recentPayments as $payment)
                            <tr>
                                <td>{{ $payment->reference_number }}</td>
                                <td>{{ $payment->company?->business_name ?? '—' }}</td>
                                <td>{!! $payment->status_badge !!}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">No payments yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
