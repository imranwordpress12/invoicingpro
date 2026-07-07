@extends('layouts.super-admin-pro')

@section('title', 'Notifications')

@section('content')
<h4 class="ip-page-title mb-4">Subscription Expiry Notifications</h4>

<div class="ip-card">
    <div class="ip-card-header">Email Notification Settings</div>
    <div class="ip-card-body">
        <p class="text-muted small">Configure when the system sends subscription expiry reminder emails to companies.</p>

        <form method="POST" action="{{ route('super-admin.notifications.update') }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Before Expiry Date (days)</label>
                    <input type="number" name="expiry_email_days_before" class="form-control" min="1" max="30" value="{{ old('expiry_email_days_before', $settings['expiry_email_days_before']) }}" required>
                    <div class="form-text">Send reminder email this many days before subscription expires.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">After Expiry Date (days)</label>
                    <input type="number" name="expiry_email_days_after" class="form-control" min="1" max="30" value="{{ old('expiry_email_days_after', $settings['expiry_email_days_after']) }}" required>
                    <div class="form-text">Send follow-up email this many days after expiry.</div>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="expiry_email_on_expiry" value="1" class="form-check-input" id="onExpiry" {{ old('expiry_email_on_expiry', $settings['expiry_email_on_expiry']) ? 'checked' : '' }}>
                        <label class="form-check-label" for="onExpiry">Send email on expiry date</label>
                    </div>
                </div>
            </div>
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-ip-primary">Save Settings</button>
            </div>
        </form>
    </div>
</div>
@endsection
