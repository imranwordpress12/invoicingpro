@extends('layouts.invoicing-pro')

@section('title', $item->exists ? 'Edit Item' : 'Create Item')

@section('content')
<div class="ip-card">
    <div class="ip-card-body">
        <form method="POST" action="{{ $item->exists ? route('company.items.update', $item) : route('company.items.store') }}">
            @csrf
            @if($item->exists) @method('PUT') @endif

            <!-- General Information -->
            <h5 class="mb-3" style="font-weight: 600;">General Information</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Item Code <span class="text-danger">*</span></label>
                    <input type="text" name="item_code" class="form-control" value="{{ old('item_code', $item->item_code) }}" placeholder="Item Code" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Item Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" placeholder="Item Name" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Item Type <span class="text-danger">*</span></label>
                    <select name="item_type" class="form-select" required>
                        <option value="" disabled {{ old('item_type', $item->item_type) ? '' : 'selected' }}>Select Item Type</option>
                        <option value="Goods" {{ old('item_type', $item->item_type) == 'Goods' ? 'selected' : '' }}>Goods</option>
                        <option value="Service" {{ old('item_type', $item->item_type) == 'Service' ? 'selected' : '' }}>Service</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sale Type</label>
                    <select name="sale_type" class="form-select">
                        <option value="" disabled {{ old('sale_type', $item->sale_type) ? '' : 'selected' }}>Select Sale Type</option>
                        <option value="Goods at standard rate (default)" {{ old('sale_type', $item->sale_type) == 'Goods at standard rate (default)' ? 'selected' : '' }}>Goods at standard rate (default)</option>
                        <option value="Goods at Reduced Rate" {{ old('sale_type', $item->sale_type) == 'Goods at Reduced Rate' ? 'selected' : '' }}>Goods at Reduced Rate</option>
                        <option value="Goods at zero-rate" {{ old('sale_type', $item->sale_type) == 'Goods at zero-rate' ? 'selected' : '' }}>Goods at zero-rate</option>
                        <option value="Petroleum Products" {{ old('sale_type', $item->sale_type) == 'Petroleum Products' ? 'selected' : '' }}>Petroleum Products</option>
                        <option value="Electricity Supply to Retailers" {{ old('sale_type', $item->sale_type) == 'Electricity Supply to Retailers' ? 'selected' : '' }}>Electricity Supply to Retailers</option>
                        <option value="SIM" {{ old('sale_type', $item->sale_type) == 'SIM' ? 'selected' : '' }}>SIM</option>
                        <option value="Gas to CNG stations" {{ old('sale_type', $item->sale_type) == 'Gas to CNG stations' ? 'selected' : '' }}>Gas to CNG stations</option>
                        @foreach($saleTypes as $type)
                            @if(!in_array($type->description, ['Goods at standard rate (default)', 'Goods at Reduced Rate', 'Goods at zero-rate', 'Petroleum Products', 'Electricity Supply to Retailers', 'SIM', 'Gas to CNG stations']))
                                <option value="{{ $type->description }}" {{ old('sale_type', $item->sale_type) == $type->description ? 'selected' : '' }}>{{ $type->description }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">HS Code</label>
                    <select name="hs_code" class="form-select">
                        <option value="" disabled {{ old('hs_code', $item->hs_code) ? '' : 'selected' }}>Select HS Code</option>
                        <option value="8432.1010" {{ old('hs_code', $item->hs_code) == '8432.1010' ? 'selected' : '' }}>8432.1010</option>
                        <option value="0304.7400" {{ old('hs_code', $item->hs_code) == '0304.7400' ? 'selected' : '' }}>0304.7400</option>
                        <option value="8479.7900" {{ old('hs_code', $item->hs_code) == '8479.7900' ? 'selected' : '' }}>8479.7900</option>
                        <option value="8415.8190" {{ old('hs_code', $item->hs_code) == '8415.8190' ? 'selected' : '' }}>8415.8190</option>
                        <option value="8453.1000" {{ old('hs_code', $item->hs_code) == '8453.1000' ? 'selected' : '' }}>8453.1000</option>
                        <option value="8417.1090" {{ old('hs_code', $item->hs_code) == '8417.1090' ? 'selected' : '' }}>8417.1090</option>
                        <option value="9505.1000" {{ old('hs_code', $item->hs_code) == '9505.1000' ? 'selected' : '' }}>9505.1000</option>
                        @foreach($hsCodes as $code)
                            @if(!in_array($code->hs_code, ['8432.1010','0304.7400','8479.7900','8415.8190','8453.1000','8417.1090','9505.1000']))
                                <option value="{{ $code->hs_code }}" {{ old('hs_code', $item->hs_code) == $code->hs_code ? 'selected' : '' }}>{{ $code->hs_code }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Rate (Tax Rate)</label>
                    <select name="rate" class="form-select">
                        <option value="" disabled {{ old('rate', $item->rate) ? '' : 'selected' }}>Select Sale Type first</option>
                        <option value="18" {{ old('rate', $item->rate) == 18 ? 'selected' : '' }}>18%</option>
                        <option value="12" {{ old('rate', $item->rate) == 12 ? 'selected' : '' }}>12%</option>
                        <option value="5" {{ old('rate', $item->rate) == 5 ? 'selected' : '' }}>5%</option>
                        <option value="0" {{ old('rate', $item->rate) == 0 ? 'selected' : '' }}>0%</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Unit of Measure</label>
                    <select name="uom" class="form-select">
                        <option value="" disabled {{ old('uom', $item->uom) ? '' : 'selected' }}>Select UoM</option>
                        <option value="PCS" {{ old('uom', $item->uom) == 'PCS' ? 'selected' : '' }}>PCS</option>
                        <option value="KG" {{ old('uom', $item->uom) == 'KG' ? 'selected' : '' }}>KG</option>
                        <option value="LTR" {{ old('uom', $item->uom) == 'LTR' ? 'selected' : '' }}>LTR</option>
                        <option value="MTR" {{ old('uom', $item->uom) == 'MTR' ? 'selected' : '' }}>MTR</option>
                        <option value="BOX" {{ old('uom', $item->uom) == 'BOX' ? 'selected' : '' }}>BOX</option>
                    </select>
                </div>
            </div>

            <!-- Pricing & Tax -->
            <h5 class="mb-3 mt-4" style="font-weight: 600;">Pricing &amp; Tax</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Purchase Price</label>
                    <input type="number" step="0.01" name="purchase_price" class="form-control" value="{{ old('purchase_price', $item->purchase_price) }}" placeholder="e.g. 500.00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sale Price</label>
                    <input type="number" step="0.01" name="sale_price" class="form-control" value="{{ old('sale_price', $item->sale_price) }}" placeholder="e.g. 750.00">
                </div>
            </div>

            <!-- Inventory & Warehouse -->
            <h5 class="mb-3 mt-4" style="font-weight: 600;">Inventory &amp; Warehouse</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Stock Quantity</label>
                    <input type="number" min="0" name="stock_quantity" class="form-control" value="{{ old('stock_quantity', $item->stock_quantity) }}" placeholder="e.g. 100">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Reorder Level</label>
                    <input type="number" min="0" name="reorder_level" class="form-control" value="{{ old('reorder_level', $item->reorder_level) }}" placeholder="e.g. 10">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" {{ old('status', $item->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $item->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <!-- Additional Information -->
            <h5 class="mb-3 mt-4" style="font-weight: 600;">Additional Information</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Enter product description (optional)">{{ old('description', $item->description) }}</textarea>
                </div>
            </div>

            <!-- Submit -->
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-ip-primary">{{ $item->exists ? 'Update' : 'Submit' }}</button>
                    <a href="{{ route('company.items.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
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
        h5 { color: #1e2a4a; }
    </style>
@endpush
@endsection