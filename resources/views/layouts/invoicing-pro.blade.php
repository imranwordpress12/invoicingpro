<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Invoicing Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --ip-sidebar: 260px;
            --ip-primary: #1e2a4a;
            --ip-accent: #6c63ff;
            --ip-active-bg: #f0edff;
            --ip-table-head: #ebe6f7;
        }
        body { background: #f4f6f9; font-family: 'Segoe UI', system-ui, sans-serif; }
        .ip-wrapper { display: flex; min-height: 100vh; }
        .ip-sidebar {
            width: var(--ip-sidebar); background: #fff; border-right: 1px solid #e8ecf1;
            position: fixed; top: 0; left: 0; bottom: 0; overflow-y: auto; z-index: 100;
        }
        .ip-brand { padding: 1.25rem 1.5rem; font-weight: 700; font-size: 1.15rem; color: var(--ip-primary); display: flex; align-items: center; gap: .6rem; }
        .ip-brand-icon { width: 32px; height: 32px; display: grid; grid-template-columns: 1fr 1fr; gap: 2px; }
        .ip-brand-icon span { border-radius: 3px; }
        .ip-nav .nav-link {
            color: #5a6474; padding: .65rem 1.5rem; font-size: .92rem; border-right: 3px solid transparent;
            display: flex; align-items: center; gap: .6rem;
        }
        .ip-nav .nav-link:hover { color: var(--ip-primary); background: #f8f9fb; }
        .ip-nav .nav-link.active { color: var(--ip-primary); background: var(--ip-active-bg); border-right-color: var(--ip-accent); font-weight: 600; }
        .ip-nav .nav-link.sub { padding-left: 2.75rem; font-size: .88rem; }
        .ip-nav .nav-link.sub::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #c5c9d2; margin-right: .25rem; }
        .ip-nav .nav-link.sub.active::before { background: var(--ip-accent); }
        .ip-main { margin-left: var(--ip-sidebar); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .ip-topbar { background: #fff; border-bottom: 1px solid #e8ecf1; padding: .85rem 1.75rem; display: flex; justify-content: flex-end; align-items: center; gap: 1rem; }
        .ip-company-name { font-weight: 600; color: var(--ip-primary); font-size: .95rem; }
        .ip-content { padding: 1.5rem 1.75rem 3rem; flex: 1; }
        .ip-page-title { font-size: 1.35rem; font-weight: 700; color: var(--ip-primary); }
        .ip-card { background: #fff; border-radius: .75rem; border: 1px solid #e8ecf1; box-shadow: 0 1px 3px rgba(0,0,0,.04); }
        .ip-card-header { padding: 1rem 1.25rem; border-bottom: 1px solid #eef1f5; font-weight: 600; color: var(--ip-primary); }
        .ip-card-body { padding: 1.25rem; }
        .ip-table thead th { background: var(--ip-table-head); color: var(--ip-primary); font-weight: 600; font-size: .85rem; border: none; white-space: nowrap; }
        .ip-table tbody td { font-size: .88rem; vertical-align: middle; }
        .btn-ip-primary { background: var(--ip-primary); color: #fff; border: none; }
        .btn-ip-primary:hover { background: #152038; color: #fff; }
        .btn-ip-filter { background: var(--ip-primary); color: #fff; }
        .stat-card-ip { border-radius: .75rem; border: 1px solid #e8ecf1; background: #fff; padding: 1.25rem; height: 100%; }
        .stat-card-ip .stat-num { font-size: 2.5rem; font-weight: 700; line-height: 1; }
        .stat-card-ip .stat-num.blue { color: #3b82f6; }
        .stat-card-ip .stat-num.green { color: #22c55e; }
        .stat-card-ip .stat-num.red { color: #ef4444; }
        .ip-footer { text-align: center; padding: 1rem; color: #9ca3af; font-size: .85rem; }
        .ip-scroll-top { position: fixed; bottom: 1.5rem; right: 1.5rem; width: 42px; height: 42px; border-radius: 50%; background: var(--ip-accent); color: #fff; border: none; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(108,99,255,.35); }
        .menu-toggle { display: none; }
        @media (max-width: 991px) {
            .ip-sidebar { transform: translateX(-100%); transition: transform .3s; }
            .ip-sidebar.show { transform: translateX(0); }
            .ip-main { margin-left: 0; }
            .menu-toggle { display: inline-flex; }
        }
    </style>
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
            <a class="nav-link {{ request()->routeIs('company.dashboard') ? 'active' : '' }}" href="{{ route('company.dashboard') }}">
                <i class="bi bi-house"></i> Dashboard
            </a>

            @php $invoiceOpen = request()->routeIs('company.invoices.*'); @endphp
            <a class="nav-link {{ $invoiceOpen ? 'active' : '' }}" data-bs-toggle="collapse" href="#invoiceMenu" aria-expanded="{{ $invoiceOpen ? 'true' : 'false' }}">
                <i class="bi bi-file-earmark-text"></i> Invoice Management <i class="bi bi-chevron-down ms-auto small"></i>
            </a>
            <div class="collapse {{ $invoiceOpen ? 'show' : '' }}" id="invoiceMenu">
                <a class="nav-link sub {{ request()->routeIs('company.invoices.submitted') ? 'active' : '' }}" href="{{ route('company.invoices.submitted') }}">Submitted Invoices</a>
                <a class="nav-link sub {{ request()->routeIs('company.invoices.drafts') ? 'active' : '' }}" href="{{ route('company.invoices.drafts') }}">Draft Invoices</a>
                <a class="nav-link sub {{ request()->routeIs('company.invoices.create') ? 'active' : '' }}" href="{{ route('company.invoices.create') }}">Create Single Invoice</a>
                <a class="nav-link sub {{ request()->routeIs('company.invoices.bulk') ? 'active' : '' }}" href="{{ route('company.invoices.bulk') }}">Bulk Upload</a>
            </div>

            @php $masterOpen = request()->routeIs('company.customers.*', 'company.items.*'); @endphp
            <a class="nav-link {{ $masterOpen ? 'active' : '' }}" data-bs-toggle="collapse" href="#masterMenu" aria-expanded="{{ $masterOpen ? 'true' : 'false' }}">
                <i class="bi bi-globe2"></i> Master Data <i class="bi bi-chevron-down ms-auto small"></i>
            </a>
            <div class="collapse {{ $masterOpen ? 'show' : '' }}" id="masterMenu">
                <a class="nav-link sub {{ request()->routeIs('company.customers.*') ? 'active' : '' }}" href="{{ route('company.customers.index') }}">Customers</a>
                <a class="nav-link sub {{ request()->routeIs('company.items.*') ? 'active' : '' }}" href="{{ route('company.items.index') }}">Items</a>
            </div>

            @php $settingsOpen = request()->routeIs('company.settings.*', 'company.account.*'); @endphp
            <a class="nav-link {{ $settingsOpen ? 'active' : '' }}" data-bs-toggle="collapse" href="#settingsMenu" aria-expanded="{{ $settingsOpen ? 'true' : 'false' }}">
                <i class="bi bi-sliders"></i> System Settings <i class="bi bi-chevron-down ms-auto small"></i>
            </a>
            <div class="collapse {{ $settingsOpen ? 'show' : '' }}" id="settingsMenu">
                <a class="nav-link sub {{ request()->routeIs('company.settings.password') ? 'active' : '' }}" href="{{ route('company.settings.password') }}">Change Password</a>
                {{--<a class="nav-link sub {{ request()->routeIs('company.account.*') ? 'active' : '' }}" href="{{ route('company.account.billing') }}">Account & Billing</a>--}}
            </div>

            <a class="nav-link {{ request()->routeIs('company.compliance') ? 'active' : '' }}" href="{{ route('company.compliance') }}">
                <i class="bi bi-headset"></i> Compliance Instructions
            </a>
        </nav>
    </aside>

    <div class="ip-main">
        <div class="ip-topbar">
            <button class="btn btn-sm btn-outline-secondary menu-toggle" onclick="document.getElementById('ipSidebar').classList.toggle('show')"><i class="bi bi-list"></i></button>
            <span class="ip-company-name">{{ auth('company')->user()?->business_name ?? auth('company')->user()?->name }}</span>
            <form action="{{ route('company.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger rounded-circle" style="width:34px;height:34px;padding:0"><i class="bi bi-box-arrow-right"></i></button>
            </form>
        </div>

        <div class="ip-content">
            @if(isset($breadcrumbs))
                <nav class="d-flex justify-content-end mb-2 small text-muted">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('company.dashboard') }}"><i class="bi bi-house"></i></a></li>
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
