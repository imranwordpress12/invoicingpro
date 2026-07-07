@extends('layouts.invoicing-pro')

@section('title', $customer->exists ? 'Edit Customer' : 'Create Customer')

@section('content')
<h4 class="ip-page-title mb-4">{{ $customer->exists ? 'Edit Customer' : 'Create Customer' }}</h4>

<div class="ip-card">
    <div class="ip-card-body">
        <form method="POST" action="{{ $customer->exists ? route('company.customers.update', $customer) : route('company.customers.store') }}">
            @csrf
            @if($customer->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Business Name *</label><input type="text" name="business_name" class="form-control" value="{{ old('business_name', $customer->business_name) }}" required></div>
                <div class="col-md-6"><label class="form-label">Contact Person</label><input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $customer->contact_person) }}"></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}"></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}"></div>
                <div class="col-md-6"><label class="form-label">NTN/CNIC</label><input type="text" name="ntn_cnic" class="form-control" value="{{ old('ntn_cnic', $customer->ntn_cnic) }}"></div>
                <div class="col-md-6"><label class="form-label">STRN</label><input type="text" name="strn" class="form-control" value="{{ old('strn', $customer->strn) }}"></div>
                <div class="col-md-6"><label class="form-label">Registration Type</label><input type="text" name="registration_type" class="form-control" value="{{ old('registration_type', $customer->registration_type) }}"></div>
                <div class="col-md-6"><label class="form-label">Province</label><input type="text" name="province" class="form-control" value="{{ old('province', $customer->province) }}"></div>
                <div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2">{{ old('address', $customer->address) }}</textarea></div>
                <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active" {{ old('status', $customer->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option><option value="inactive">Inactive</option></select></div>
            </div>
            <div class="mt-4 text-end">
                <a href="{{ route('company.customers.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-ip-primary">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection
