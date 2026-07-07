@extends('layouts.invoicing-pro')

@section('title', 'Create Single Invoice')

@section('content')
<h4 class="ip-page-title mb-4">Create Single Invoice</h4>

<form method="POST" action="{{ route('company.invoices.store') }}" id="invoiceForm">
    @csrf
    <div class="ip-card mb-3">
        <div class="ip-card-header">Invoice Details</div>
        <div class="ip-card-body">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Buyer NTN/CNIC</label><input type="text" name="buyer_ntn_cnic" id="buyer_ntn" class="form-control" value="{{ old('buyer_ntn_cnic') }}"></div>
                <div class="col-md-4"><label class="form-label">Buyer Business Name *</label><input type="text" name="buyer_business_name" id="buyer_name" class="form-control" value="{{ old('buyer_business_name') }}" required></div>
                <div class="col-md-4"><label class="form-label">Buyer Address</label><input type="text" name="buyer_address" id="buyer_address" class="form-control" value="{{ old('buyer_address') }}"></div>
                <div class="col-md-4"><label class="form-label">Buyer Registration Type</label><select name="buyer_registration_type" class="form-select"><option value="">Select</option><option>Registered</option><option>Unregistered</option></select></div>
                <div class="col-md-4"><label class="form-label">Buyer Province</label><select name="buyer_province" class="form-select"><option value="">Select</option>@foreach(['Punjab','Sindh','KPK','Balochistan','ICT'] as $p)<option value="{{ $p }}">{{ $p }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">Buyer STRN</label><input type="text" name="buyer_strn" class="form-control"></div>
                <div class="col-md-4"><label class="form-label">Invoice Date *</label><input type="date" name="invoice_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required></div>
                <div class="col-md-4"><label class="form-label">Invoice Type</label><select name="invoice_type" class="form-select"><option value="sale">Sale</option><option value="debit">Debit</option><option value="credit">Credit</option></select></div>
                <div class="col-md-4"><label class="form-label">Invoice Reference No</label><input type="text" name="invoice_reference_no" class="form-control"></div>
                @if($customers->isNotEmpty())
                <div class="col-12"><label class="form-label">Load from Customer</label>
                    <select id="customerSelect" class="form-select"><option value="">— Select —</option>
                    @foreach($customers as $c)<option data-ntn="{{ $c->ntn_cnic }}" data-name="{{ $c->business_name }}" data-address="{{ $c->address }}">{{ $c->business_name }}</option>@endforeach</select>
                </div>@endif
            </div>
        </div>
    </div>

    <div class="ip-card mb-3">
        <div class="ip-card-header">Item Details</div>
        <div class="ip-card-body">
            <div class="row g-2 align-items-end mb-3">
                <div class="col-md-3"><label class="form-label small">Description</label><input id="li_desc" class="form-control form-control-sm"></div>
                <div class="col-md-2"><label class="form-label small">HS Code</label><input id="li_hs" class="form-control form-control-sm"></div>
                <div class="col-md-1"><label class="form-label small">Rate %</label><input type="number" id="li_rate" class="form-control form-control-sm" value="18"></div>
                <div class="col-md-1"><label class="form-label small">UoM</label><input id="li_uom" class="form-control form-control-sm" value="PCS"></div>
                <div class="col-md-2"><label class="form-label small">Price/Unit</label><input type="number" id="li_price" class="form-control form-control-sm" step="0.01"></div>
                <div class="col-md-1"><label class="form-label small">Qty</label><input type="number" id="li_qty" class="form-control form-control-sm" value="1"></div>
                <div class="col-md-2 text-end"><button type="button" class="btn btn-warning btn-sm" id="addLineBtn">Add Item</button></div>
            </div>
            <table class="table ip-table table-sm" id="linesTable">
                <thead><tr><th>Description</th><th>HS</th><th>Rate</th><th>Qty</th><th>Price</th><th>Excl ST</th><th>Tax</th><th>Total</th><th></th></tr></thead>
                <tbody></tbody>
            </table>
            <div id="lineItemsHidden"></div>
        </div>
    </div>
    <div class="text-end gap-2 d-flex justify-content-end">
        <button type="submit" name="action" value="draft" class="btn btn-outline-danger">Save as Draft</button>
        <button type="submit" name="action" value="submit" class="btn btn-primary" style="background:#a78bfa;border:none">Submit Invoice</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
let lineIndex=0; const tbody=document.querySelector('#linesTable tbody'); const hidden=document.getElementById('lineItemsHidden');
document.getElementById('customerSelect')?.addEventListener('change',function(){const o=this.selectedOptions[0];if(!o.value)return;buyer_ntn.value=o.dataset.ntn||'';buyer_name.value=o.dataset.name||'';buyer_address.value=o.dataset.address||'';});
document.getElementById('addLineBtn').onclick=()=>{const desc=li_desc.value.trim(),price=+li_price.value||0,qty=+li_qty.value||1,rate=+li_rate.value||0;if(!desc||!price)return;const excl=+(qty*price).toFixed(2),tax=+(excl*rate/100).toFixed(2),total=+(excl+tax).toFixed(2),i=lineIndex++;const tr=document.createElement('tr');tr.innerHTML=`<td>${desc}</td><td>${li_hs.value}</td><td>${rate}%</td><td>${qty}</td><td>${price}</td><td>${excl}</td><td>${tax}</td><td>${total}</td><td><button type=button class="btn btn-sm text-danger remove-line">×</button></td>`;tbody.appendChild(tr);[['product_description',desc],['hs_code',li_hs.value],['rate',rate],['uom',li_uom.value],['quantity',qty],['price_per_unit',price],['value_sales_excl_st',excl],['sales_tax',tax],['total_sales_value',total]].forEach(([f,v])=>{const inp=document.createElement('input');inp.type='hidden';inp.name=`line_items[${i}][${f}]`;inp.value=v;hidden.appendChild(inp);});};
tbody.onclick=e=>{if(!e.target.classList.contains('remove-line'))return;e.target.closest('tr').remove();};
document.getElementById('invoiceForm').onsubmit=e=>{if(!tbody.children.length){e.preventDefault();alert('Add at least one line item.');}};
</script>
@endpush
