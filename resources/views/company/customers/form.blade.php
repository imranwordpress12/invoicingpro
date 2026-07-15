@extends('layouts.invoicing-pro')

@section('title', $customer->exists ? 'Edit Customer' : 'Create Customer')

@section('content')
<div class="ip-card">
    <div class="ip-card-body">
        <form method="POST" action="{{ $customer->exists ? route('company.customers.update', $customer) : route('company.customers.store') }}">
            @csrf
            @if($customer->exists) @method('PUT') @endif

            <!-- Business Name & NTN/CNIC -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Business Name <span class="text-danger">*</span></label>
                    <input type="text" name="business_name" class="form-control" value="{{ old('business_name', $customer->business_name) }}" placeholder="Business Name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">NTN / CNIC <span class="text-danger">*</span></label>
                    <input type="text" name="ntn_cnic" class="form-control" value="{{ old('ntn_cnic', $customer->ntn_cnic) }}" placeholder="NTN / CNIC" required>
                </div>
            </div>

            <!-- Province & Buyer Registration Type -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Province <span class="text-danger">*</span></label>
                    <select name="province" class="form-select" required>
                        <option value="" disabled {{ old('province', $customer->province) ? '' : 'selected' }}>Select Province</option>
                        <option value="BALOCHISTAN" {{ old('province', $customer->province) == 'BALOCHISTAN' ? 'selected' : '' }}>BALOCHISTAN</option>
                        <option value="AZAD JAMMU AND KASHMIR" {{ old('province', $customer->province) == 'AZAD JAMMU AND KASHMIR' ? 'selected' : '' }}>AZAD JAMMU AND KASHMIR</option>
                        <option value="CAPITAL TERRITORY" {{ old('province', $customer->province) == 'CAPITAL TERRITORY' ? 'selected' : '' }}>CAPITAL TERRITORY</option>
                        <option value="KHYBER PAKHTUNKHWA" {{ old('province', $customer->province) == 'KHYBER PAKHTUNKHWA' ? 'selected' : '' }}>KHYBER PAKHTUNKHWA</option>
                        <option value="PUNJAB" {{ old('province', $customer->province) == 'PUNJAB' ? 'selected' : '' }}>PUNJAB</option>
                        <option value="SINDH" {{ old('province', $customer->province) == 'SINDH' ? 'selected' : '' }}>SINDH</option>
                        <option value="GILGIT BALTISTAN" {{ old('province', $customer->province) == 'GILGIT BALTISTAN' ? 'selected' : '' }}>GILGIT BALTISTAN</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Buyer Registration Type <span class="text-danger">*</span></label>
                    <select name="registration_type" class="form-select" required>
                        <option value="" disabled {{ old('registration_type', $customer->registration_type) ? '' : 'selected' }}>Select Buyer Registration Type</option>
                        <option value="Registered" {{ old('registration_type', $customer->registration_type) == 'Registered' ? 'selected' : '' }}>Registered</option>
                        <option value="Unregistered" {{ old('registration_type', $customer->registration_type) == 'Unregistered' ? 'selected' : '' }}>Unregistered</option>
                    </select>
                </div>
            </div>

            <!-- STRN & Contact Person -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">STRN</label>
                    <input type="text" name="strn" class="form-control" value="{{ old('strn', $customer->strn) }}" placeholder="STRN">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Contact Person</label>
                    <input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $customer->contact_person) }}" placeholder="Contact Person">
                </div>
            </div>

            <!-- Email & Contact Number -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}" placeholder="Email">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}" placeholder="Contact Number">
                </div>
            </div>

            <!-- Status & Address -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ old('status', $customer->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $customer->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Address <span class="text-danger">*</span></label>
                    <textarea name="address" class="form-control" rows="1" placeholder="Address" required>{{ old('address', $customer->address) }}</textarea>
                </div>
            </div>

            <!-- Submit -->
            <div class="mt-4">
                <button type="submit" class="btn btn-ip-primary">{{ $customer->exists ? 'Update' : 'Submit' }}</button>
                <a href="{{ route('company.customers.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('styles')
    <style>
        .ip-card-body { padding: 1.5rem; }
        .form-label { font-weight: 600; font-size: 0.9rem; }
        .ip-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #e8ecf1; }
        .ip-card-body { padding: 2rem; }
        .btn-ip-primary { background: #4f46e5; color: #fff; border: none; padding: 0.6rem 2.5rem; border-radius: 8px; font-weight: 500; }
        .btn-ip-primary:hover { background: #4338ca; color: #fff; }
        .btn-outline-secondary { padding: 0.6rem 2rem; border-radius: 8px; }
    </style>
@endpush
@endsection