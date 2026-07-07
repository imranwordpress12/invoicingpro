@extends('layouts.super-admin-pro')

@section('title', 'Change Password')

@section('content')
<h4 class="ip-page-title mb-4">Password Management</h4>

<div class="ip-card">
    <div class="ip-card-body">
        <form method="POST" action="{{ route('super-admin.settings.password.update') }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Current Password *</label><input type="password" name="current_password" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">New Password *</label><input type="password" name="password" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Confirm New Password *</label><input type="password" name="password_confirmation" class="form-control" required></div>
            </div>
            <div class="text-end mt-4"><button type="submit" class="btn btn-ip-primary">Update Password</button></div>
        </form>
    </div>
</div>
@endsection
