@extends('layouts.invoicing-pro')

@section('title', 'Customers Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="ip-page-title mb-0">Customers Management</h4>
    <a href="{{ route('company.customers.create') }}" class="btn btn-sm btn-ip-primary">Create Customer</a>
</div>

<div class="ip-card">
    <div class="ip-card-body">
        <form method="GET" class="mb-3">
            <label class="form-label small">Search:</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Type to search..." value="{{ request('search') }}" style="max-width:320px">
        </form>
        <div class="table-responsive">
            <table class="table ip-table mb-0">
                <thead>
                    <tr><th>Business Name</th><th>Contact Person</th><th>Email</th><th>NTN/CNIC</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>{{ $customer->business_name }}</td>
                            <td>{{ $customer->contact_person ?? '—' }}</td>
                            <td>{{ $customer->email ?? '—' }}</td>
                            <td>{{ $customer->ntn_cnic ?? '—' }}</td>
                            <td>{!! $customer->status_badge !!}</td>
                            <td>
                                <a href="{{ route('company.customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('company.customers.destroy', $customer) }}" method="POST" class="d-inline">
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
        <div class="mt-3">{{ $customers->links() }}</div>
    </div>
</div>
@endsection
