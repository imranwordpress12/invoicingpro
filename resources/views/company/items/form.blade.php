@extends('layouts.invoicing-pro')

@section('title', $item->exists ? 'Edit Item' : 'Create Item')

@section('content')
<h4 class="ip-page-title mb-4">{{ $item->exists ? 'Edit Item' : 'Create Item' }}</h4>
<div class="ip-card"><div class="ip-card-body">
<form method="POST" action="{{ $item->exists ? route('company.items.update', $item) : route('company.items.store') }}">
@csrf @if($item->exists) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-4"><label class="form-label">Item Code</label><input name="item_code" class="form-control" value="{{ old('item_code', $item->item_code) }}"></div>
<div class="col-md-4"><label class="form-label">Item Name *</label><input name="name" class="form-control" value="{{ old('name', $item->name) }}" required></div>
<div class="col-md-4"><label class="form-label">Item Type</label><input name="item_type" class="form-control" value="{{ old('item_type', $item->item_type) }}"></div>
<div class="col-md-4"><label class="form-label">HS Code</label><input name="hs_code" class="form-control" value="{{ old('hs_code', $item->hs_code) }}"></div>
<div class="col-md-4"><label class="form-label">UoM</label><input name="uom" class="form-control" value="{{ old('uom', $item->uom) }}"></div>
<div class="col-md-4"><label class="form-label">Rate (%)</label><input type="number" step="0.01" name="rate" class="form-control" value="{{ old('rate', $item->rate) }}"></div>
<div class="col-md-4"><label class="form-label">Purchase Price</label><input type="number" step="0.01" name="purchase_price" class="form-control" value="{{ old('purchase_price', $item->purchase_price) }}"></div>
<div class="col-md-4"><label class="form-label">Sale Price</label><input type="number" step="0.01" name="sale_price" class="form-control" value="{{ old('sale_price', $item->sale_price) }}"></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
</div>
<div class="mt-4 text-end"><a href="{{ route('company.items.index') }}" class="btn btn-outline-secondary">Cancel</a><button class="btn btn-ip-primary">Save</button></div>
</form>
</div></div>
@endsection
