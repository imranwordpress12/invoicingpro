@extends('layouts.super-admin-pro')

@section('title', 'Company Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="ip-page-title mb-0">Company Management</h4>
    <a href="{{ route('super-admin.companies.create') }}" class="btn btn-sm btn-ip-primary">Add Company</a>
</div>

<div class="ip-card">
    <div class="ip-card-body">
        <form method="GET" class="row g-2 align-items-end mb-3">
            <div class="col-md-4">
                <label class="form-label small">Search:</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Type to search..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Status:</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach(['trial','active','suspended','expired'] as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><button type="submit" class="btn btn-sm btn-ip-primary">Filter</button></div>
        </form>

        <div class="table-responsive">
            <table class="table ip-table mb-0">
                <thead>
                    <tr>
                        <th>Business Name</th>
                        <th>Login Email</th>
                        <th>Subscription</th>
                        <th>FBR NTN</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($companies as $company)
                        <tr>
                            <td>{{ $company->business_name ?? $company->name }}</td>
                            <td>{{ $company->email }}</td>
                            <td>{{ ucfirst($company->billing_cycle ?? 'monthly') }}</td>
                            <td>{{ $company->fbr_ntn_number ?? '—' }}</td>
                            <td>{!! $company->status_badge !!}</td>
                            <td>
                                <a href="{{ route('super-admin.companies.edit', $company) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('super-admin.companies.destroy', $company) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm>Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">There are no records to display</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $companies->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
