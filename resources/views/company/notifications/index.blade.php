@extends('layouts.invoicing-pro')

@section('title', 'Notifications')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Notifications</h4>
    <form action="{{ route('company.notifications.read-all') }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-outline-secondary btn-sm">Mark all as read</button>
    </form>
</div>

<div class="card border-0 shadow-sm">
    <div class="list-group list-group-flush">
        @forelse($notifications as $notification)
            <div class="list-group-item {{ $notification->isRead() ? '' : 'bg-light' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="d-flex">
                        <div class="rounded-circle bg-{{ $notification->color ?? 'primary' }} bg-opacity-10 p-2 me-3">
                            <i class="bi bi-{{ $notification->icon ?? 'bell' }} text-{{ $notification->color ?? 'primary' }}"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 {{ $notification->isRead() ? 'text-muted' : 'fw-bold' }}">{{ $notification->title }}</h6>
                            <p class="mb-1 text-muted small">{{ $notification->message }}</p>
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                            @if($notification->action_url)
                                <a href="{{ $notification->action_url }}" class="btn btn-sm btn-link p-0 ms-2">{{ $notification->action_text ?? 'View' }}</a>
                            @endif
                        </div>
                    </div>
                    @unless($notification->isRead())
                        <form action="{{ route('company.notifications.read', $notification) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Mark read</button>
                        </form>
                    @endunless
                </div>
            </div>
        @empty
            <div class="list-group-item text-center text-muted py-5">No notifications</div>
        @endforelse
    </div>
    @if($notifications->hasPages())
        <div class="card-footer bg-white">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
