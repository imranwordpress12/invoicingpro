@extends('layouts.app-panel', [
    'panelTitle' => 'Company Portal',
    'sidebarBg' => '#065f46',
    'dashboardRoute' => route('company.dashboard'),
    'logoutRoute' => route('company.logout'),
    'userName' => auth('company')->user()?->name,
])

@section('sidebar')
<ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('company.dashboard') ? 'active' : '' }}" href="{{ route('company.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('company.profile.*') ? 'active' : '' }}" href="{{ route('company.profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('company.subscription.*') ? 'active' : '' }}" href="{{ route('company.subscription.index') }}"><i class="bi bi-box-seam me-2"></i>Subscription</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('company.billing.*') ? 'active' : '' }}" href="{{ route('company.billing.index') }}"><i class="bi bi-wallet2 me-2"></i>Billing</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('company.invoices.*') ? 'active' : '' }}" href="{{ route('company.invoices.index') }}"><i class="bi bi-receipt me-2"></i>Invoices</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('company.payments.*') ? 'active' : '' }}" href="{{ route('company.payments.index') }}"><i class="bi bi-credit-card me-2"></i>Payments</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('company.notifications.*') ? 'active' : '' }}" href="{{ route('company.notifications.index') }}"><i class="bi bi-bell me-2"></i>Notifications</a></li>
</ul>
@endsection

@section('topbar-actions')
    @php $unread = auth('company')->user()?->unreadNotifications()->count() ?? 0; @endphp
    <a href="{{ route('company.notifications.index') }}" class="btn btn-sm btn-outline-secondary position-relative">
        <i class="bi bi-bell"></i>
        @if($unread > 0)<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unread }}</span>@endif
    </a>
@endsection
