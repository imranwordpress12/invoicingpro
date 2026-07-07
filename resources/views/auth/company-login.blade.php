@extends('layouts.auth')

@section('subtitle', 'Company Login')

@section('content')
<h5 class="mb-4">Company Portal</h5>
<form method="POST" action="{{ route('company.login') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="remember" class="form-check-input" id="remember">
        <label class="form-check-label" for="remember">Remember me</label>
    </div>
    <button type="submit" class="btn btn-primary w-100">Sign In</button>
</form>
<p class="text-muted small text-center mt-3 mb-0">Demo: company@demo.com / password</p>
@endsection
