<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Invoicing Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('layouts.partials.invoicing-pro-styles')
    @stack('styles')
</head>
<body>
<div class="ip-wrapper">
    <aside class="ip-sidebar" id="ipSidebar">
        <div class="ip-brand">
            <div class="ip-brand-icon">
                <span style="background:#ef4444"></span><span style="background:#3b82f6"></span>
                <span style="background:#f59e0b"></span><span style="background:#22c55e"></span>
            </div>
            Invoicing Pro
        </div>
        <nav class="ip-nav nav flex-column py-2">
            <a class="nav-link {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}" href="{{ route('super-admin.dashboard') }}">
                <i class="bi bi-house"></i> Dashboard
            </a>

            <a class="nav-link {{ request()->routeIs('super-admin.companies.*') ? 'active' : '' }}" href="{{ route('super-admin.companies.index') }}">
                <i class="bi bi-buildings"></i> Company Management
            </a>

            @php $paymentsOpen = request()->routeIs('super-admin.payments.*'); @endphp
            <a class="nav-link {{ $paymentsOpen ? 'active' : '' }}" data-bs-toggle="collapse" href="#paymentsMenu" aria-expanded="{{ $paymentsOpen ? 'true' : 'false' }}">
                <i class="bi bi-credit-card"></i> Company Payments <i class="bi bi-chevron-down ms-auto small"></i>
            </a>
            <div class="collapse {{ $paymentsOpen ? 'show' : '' }}" id="paymentsMenu">
                <a class="nav-link sub {{ request('status') === 'pending' || (request()->routeIs('super-admin.payments.index') && !request('status')) ? 'active' : '' }}" href="{{ route('super-admin.payments.index', ['status' => 'pending']) }}">Pending</a>
                <a class="nav-link sub {{ request('status') === 'paid' ? 'active' : '' }}" href="{{ route('super-admin.payments.index', ['status' => 'paid']) }}">Paid</a>
                <a class="nav-link sub {{ request('status') === 'refunded' ? 'active' : '' }}" href="{{ route('super-admin.payments.index', ['status' => 'refunded']) }}">Refunded</a>
            </div>

            <a class="nav-link {{ request()->routeIs('super-admin.notifications.*') ? 'active' : '' }}" href="{{ route('super-admin.notifications.index') }}">
                <i class="bi bi-bell"></i> Notifications
            </a>

            @php $settingsOpen = request()->routeIs('super-admin.settings.*'); @endphp
            <a class="nav-link {{ $settingsOpen ? 'active' : '' }}" data-bs-toggle="collapse" href="#settingsMenu" aria-expanded="{{ $settingsOpen ? 'true' : 'false' }}">
                <i class="bi bi-sliders"></i> System Settings <i class="bi bi-chevron-down ms-auto small"></i>
            </a>
            <div class="collapse {{ $settingsOpen ? 'show' : '' }}" id="settingsMenu">
                <a class="nav-link sub {{ request()->routeIs('super-admin.settings.password') ? 'active' : '' }}" href="{{ route('super-admin.settings.password') }}">Change Password</a>
            </div>

            <a class="nav-link {{ request()->routeIs('super-admin.audit-logs.*') ? 'active' : '' }}" href="{{ route('super-admin.audit-logs.index') }}">
                <i class="bi bi-journal-text"></i> Audit Logs
            </a>
        </nav>
    </aside>

    <div class="ip-main">
        <div class="ip-topbar">
            <button class="btn btn-sm btn-outline-secondary menu-toggle" onclick="document.getElementById('ipSidebar').classList.toggle('show')"><i class="bi bi-list"></i></button>
            <span class="ip-user-name">Super Admin</span>
            <form action="{{ route('super-admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger rounded-circle" style="width:34px;height:34px;padding:0"><i class="bi bi-box-arrow-right"></i></button>
            </form>
        </div>

        <div class="ip-content">
            @if(isset($breadcrumbs))
                <nav class="d-flex justify-content-end mb-2 small text-muted">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bi bi-house"></i></a></li>
                        @foreach($breadcrumbs as $crumb)
                            @if($loop->last)
                                <li class="breadcrumb-item active">{{ $crumb['label'] }}</li>
                            @else
                                <li class="breadcrumb-item"><a href="{{ $crumb['url'] ?? '#' }}">{{ $crumb['label'] }}</a></li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            @endif

            @if(session('success') || session('error') || session('warning') || $errors->any())
                <div class="mb-3">@include('components.flash')</div>
            @endif

            @yield('content')
        </div>

        <div class="ip-footer">Copyright {{ date('Y') }} © All rights reserved by InvoicingPro</div>
    </div>
</div>

<button class="ip-scroll-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Scroll to top"><i class="bi bi-arrow-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
        e.preventDefault();
        const form = el.closest('form');
        Swal.fire({ title: 'Are you sure?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444' })
            .then(r => { if (r.isConfirmed) form ? form.submit() : window.location = el.href; });
    });
});
</script>
@stack('scripts')
</body>
</html>
