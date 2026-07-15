@extends('layouts.invoicing-pro')

@section('title', 'Items Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="ip-page-title mb-0">Items Management</h4>
    <a href="{{ route('company.items.create') }}" class="btn btn-sm btn-ip-primary">Create Item</a>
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
                    <tr>
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th>Item Type</th>
                        <th>UoM</th>
                        <th>Stock Qty</th>
                        <th>Reorder</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ $item->item_code ?? '—' }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->item_type ?? '—' }}</td>
                            <td>{{ $item->uom ?? '—' }}</td>
                            <td>{{ $item->stock_quantity }}</td>
                            <td>{{ $item->reorder_level }}</td>
                            <td>{{ ucfirst($item->status) }}</td>
                            <td>
                                <a href="{{ route('company.items.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('company.items.destroy', $item) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" data-confirm>Delete</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">There are no records to display</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $items->links() }}</div>
    </div>
</div>
@endsection
