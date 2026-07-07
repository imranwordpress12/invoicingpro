@extends('layouts.super-admin-pro')

@section('title', 'Audit Logs')

@section('content')
<h4 class="ip-page-title mb-4">Company Action Logs</h4>

<div class="ip-card">
    <div class="ip-card-body">
        <form method="GET" class="mb-3">
            <label class="form-label small">Search:</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Action, email, description..." value="{{ request('search') }}" style="max-width:360px">
        </form>

        <div class="table-responsive">
            <table class="table ip-table mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Actor</th>
                        <th>Action</th>
                        <th>Entity</th>
                        <th>Description</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $log->actor_name ?? $log->actor_email ?? '—' }}</td>
                            <td><span class="badge bg-secondary">{{ $log->action }}</span></td>
                            <td>{{ class_basename($log->entity_type ?? '') }} #{{ $log->entity_id }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($log->description, 50) }}</td>
                            <td>{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">There are no records to display</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $logs->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
