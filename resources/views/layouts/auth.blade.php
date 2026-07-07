<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') — {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1e3a5f 0%, #0d1b2a 100%); min-height: 100vh; }
        .auth-card { border: none; border-radius: 1rem; box-shadow: 0 20px 60px rgba(0,0,0,.3); }
        .auth-brand { font-weight: 700; font-size: 1.5rem; color: #fff; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center py-5">
    <div class="container" style="max-width: 440px;">
        <div class="text-center mb-4">
            <div class="auth-brand"><i class="bi bi-receipt-cutoff me-2"></i>{{ config('app.name') }}</div>
            <p class="text-white-50 small mt-1">@yield('subtitle', 'Sign in to continue')</p>
        </div>
        @include('components.flash')
        <div class="card auth-card">
            <div class="card-body p-4">
                @yield('content')
            </div>
        </div>
        <p class="text-center text-white-50 small mt-3">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
