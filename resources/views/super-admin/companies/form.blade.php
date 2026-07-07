@extends('layouts.super-admin-pro')

@section('title', $company->exists ? 'Edit Company' : 'Add Company')

@section('content')
<h4 class="ip-page-title mb-4">{{ $company->exists ? 'Edit Company' : 'Add Company' }}</h4>

<form method="POST" action="{{ $company->exists ? route('super-admin.companies.update', $company) : route('super-admin.companies.store') }}">
    @csrf
    @if($company->exists) @method('PUT') @endif

    <div class="ip-card mb-3">
        <div class="ip-card-header">Basic Information</div>
        <div class="ip-card-body">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Company Name *</label><input name="name" class="form-control" value="{{ old('name', $company->name) }}" required></div>
                <div class="col-md-6"><label class="form-label">Business Name</label><input name="business_name" class="form-control" value="{{ old('business_name', $company->business_name) }}"></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone', $company->phone) }}"></div>
                <div class="col-md-6"><label class="form-label">Subscription Type *</label>
                    <select name="billing_cycle" class="form-select" required>
                        <option value="monthly" {{ old('billing_cycle', $company->billing_cycle) === 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="yearly" {{ old('billing_cycle', $company->billing_cycle) === 'yearly' ? 'selected' : '' }}>Yearly</option>
                    </select>
                </div>
                <div class="col-md-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2">{{ old('address', $company->address) }}</textarea></div>
                <div class="col-md-4"><label class="form-label">City</label><input name="city" class="form-control" value="{{ old('city', $company->city) }}"></div>
                <div class="col-md-4"><label class="form-label">State</label><input name="state" class="form-control" value="{{ old('state', $company->state) }}"></div>
                <div class="col-md-4"><label class="form-label">Country</label><input name="country" class="form-control" value="{{ old('country', $company->country ?? 'PK') }}"></div>
                <div class="col-md-4"><label class="form-label">Owner Name</label><input name="owner_name" class="form-control" value="{{ old('owner_name', $company->owner_name) }}"></div>
                <div class="col-md-4"><label class="form-label">Owner Email</label><input name="owner_email" type="email" class="form-control" value="{{ old('owner_email', $company->owner_email) }}"></div>
                <div class="col-md-4"><label class="form-label">Owner Phone</label><input name="owner_phone" class="form-control" value="{{ old('owner_phone', $company->owner_phone) }}"></div>
            </div>
        </div>
    </div>

    <div class="ip-card mb-3">
        <div class="ip-card-header">Login Details</div>
        <div class="ip-card-body">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Login Email *</label><input name="email" type="email" class="form-control" value="{{ old('email', $company->email) }}" required></div>
                <div class="col-md-6"><label class="form-label">Password {{ $company->exists ? '(leave blank to keep)' : '*' }}</label><input name="password" type="password" class="form-control" {{ $company->exists ? '' : 'required' }}></div>
                <div class="col-md-6"><label class="form-label">Confirm Password</label><input name="password_confirmation" type="password" class="form-control"></div>
            </div>
            <p class="small text-muted mb-0 mt-2">Company uses these credentials to log in to its CRM Dashboard.</p>
        </div>
    </div>

    <div class="ip-card mb-3">
        <div class="ip-card-header">FBR Credentials</div>
        <div class="ip-card-body">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Secret Key</label><input name="fbr_secret_key" type="password" class="form-control" placeholder="{{ $company->exists && $company->fbr_secret_key ? '••••••••' : '' }}"></div>
                <div class="col-md-6"><label class="form-label">Token ID</label><input name="fbr_token_id" class="form-control" value="{{ old('fbr_token_id', $company->fbr_token_id) }}"></div>
                <div class="col-md-6"><label class="form-label">NTN Number</label><input name="fbr_ntn_number" class="form-control" value="{{ old('fbr_ntn_number', $company->fbr_ntn_number) }}"></div>
                <div class="col-md-6"><label class="form-label">ID Card</label><input name="fbr_id_card" class="form-control" value="{{ old('fbr_id_card', $company->fbr_id_card) }}"></div>
            </div>
        </div>
    </div>

    <div class="text-end">
        <a href="{{ route('super-admin.companies.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-ip-primary">Save Company</button>
    </div>
</form>
@endsection
