<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; --sidebar-bg: {{ $sidebarBg ?? '#1e293b' }}; }
        body { background: #f1f5f9; }
        .sidebar { width: var(--sidebar-width); min-height: 100vh; background: var(--sidebar-bg); position: fixed; top: 0; left: 0; z-index: 100; }
        .sidebar .nav-link { color: rgba(255,255,255,.75); padding: .6rem 1.25rem; border-radius: .375rem; margin: .1rem .75rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.1); }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: .75rem 1.5rem; }
        .content-area { padding: 1.5rem; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="sidebar d-flex flex-column">
        <div class="p-3 border-bottom border-secondary border-opacity-25">
            <a href="{{ $dashboardRoute ?? '#' }}" class="text-white text-decoration-none fw-bold">
                <i class="bi bi-receipt-cutoff me-2"></i>{{ $panelTitle ?? config('app.name') }}
            </a>
        </div>
        <div class="flex-grow-1 py-2 overflow-auto">
            @yield('sidebar')
        </div>
        <div class="p-3 border-top border-secondary border-opacity-25">
            <div class="text-white-50 small">{{ $userName ?? '' }}</div>
        </div>
    </nav>

    <div class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.querySelector('.sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                @hasSection('breadcrumb')
                    <nav aria-label="breadcrumb" class="d-inline-block ms-2">
                        @yield('breadcrumb')
                    </nav>
                @endif
            </div>
            <div class="d-flex align-items-center gap-3">
                @yield('topbar-actions')
                <form action="{{ $logoutRoute ?? '#' }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </div>
        </div>
        <div class="content-area">
            @include('components.flash')
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('[data-confirm]').forEach(el => {
            el.addEventListener('click', e => {
                e.preventDefault();
                const form = el.closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: el.dataset.confirm || 'This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'Yes, proceed'
                }).then(r => { if (r.isConfirmed) form ? form.submit() : window.location = el.href; });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
