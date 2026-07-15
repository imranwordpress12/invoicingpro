@extends('layouts.invoicing-pro')

@section('title', 'Create Single Invoice')

@section('content')
<div class="ip-card">
    <div class="ip-card-body">
        <form method="POST" action="{{ route('company.invoices.store') }}" id="invoiceForm">
            @csrf

            <!-- Invoice Details Section -->
            <h5 class="mb-3" style="font-weight: 600;">Invoice Details</h5>

            <div class="row g-3 mb-4">
                <!-- Buyer NTN/CNIC -->
                <div class="col-md-4">
                    <label class="form-label">Buyer NTN/CNIC</label>
                    <input type="text" name="buyer_ntn_cnic" id="buyer_ntn" class="form-control" value="{{ old('buyer_ntn_cnic') }}" placeholder="Enter 7-digit NTN and 13-digit CNIC without dashes">
                </div>

                <!-- Buyer Business Name -->
                <div class="col-md-4">
                    <label class="form-label">Buyer Business Name <span class="text-danger">*</span></label>
                    <input type="text" name="buyer_business_name" id="buyer_name" class="form-control" value="{{ old('buyer_business_name') }}" required>
                </div>

                <!-- Buyer Address -->
                <div class="col-md-4">
                    <label class="form-label">Buyer Address</label>
                    <input type="text" name="buyer_address" id="buyer_address" class="form-control" value="{{ old('buyer_address') }}" placeholder="Buyer Address">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <!-- Buyer Province -->
                <div class="col-md-4">
                    <label class="form-label">Buyer Province</label>
                    <select name="buyer_province" class="form-select" id="buyerProvince">
                        <option value="" disabled {{ old('buyer_province') ? '' : 'selected' }}>Select Buyer Province</option>
                        <option value="BALOCHISTAN" {{ old('buyer_province') == 'BALOCHISTAN' ? 'selected' : '' }}>BALOCHISTAN</option>
                        <option value="AZAD JAMMU AND KASHMIR" {{ old('buyer_province') == 'AZAD JAMMU AND KASHMIR' ? 'selected' : '' }}>AZAD JAMMU AND KASHMIR</option>
                        <option value="CAPITAL TERRITORY" {{ old('buyer_province') == 'CAPITAL TERRITORY' ? 'selected' : '' }}>CAPITAL TERRITORY</option>
                        <option value="KHYBER PAKHTUNKHWA" {{ old('buyer_province') == 'KHYBER PAKHTUNKHWA' ? 'selected' : '' }}>KHYBER PAKHTUNKHWA</option>
                        <option value="PUNJAB" {{ old('buyer_province') == 'PUNJAB' ? 'selected' : '' }}>PUNJAB</option>
                        <option value="SINDH" {{ old('buyer_province') == 'SINDH' ? 'selected' : '' }}>SINDH</option>
                        <option value="GILGIT BALTISTAN" {{ old('buyer_province') == 'GILGIT BALTISTAN' ? 'selected' : '' }}>GILGIT BALTISTAN</option>
                    </select>
                </div>

                <!-- Buyer STRN -->
                <div class="col-md-4">
                    <label class="form-label">Buyer STRN</label>
                    <input type="text" name="buyer_strn" class="form-control" value="{{ old('buyer_strn') }}" placeholder="Buyer STRN">
                </div>

                <!-- Buyer Registration Type -->
                <div class="col-md-4">
                    <label class="form-label">Buyer Registration Type</label>
                    <select name="buyer_registration_type" class="form-select">
                        <option value="" disabled {{ old('buyer_registration_type') ? '' : 'selected' }}>Select Buyer Registration Type</option>
                        <option value="Registered" {{ old('buyer_registration_type') == 'Registered' ? 'selected' : '' }}>Registered</option>
                        <option value="Unregistered" {{ old('buyer_registration_type') == 'Unregistered' ? 'selected' : '' }}>Unregistered</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <!-- Invoice Date -->
                <div class="col-md-4">
                    <label class="form-label">Invoice Date</label>
                    <input type="date" name="invoice_date" class="form-control" value="{{ old('invoice_date', now()->format('Y-m-d')) }}">
                </div>

                <!-- Invoice Type -->
                <div class="col-md-4">
                    <label class="form-label">Invoice Type</label>
                    <select name="invoice_type" class="form-select">
                        <option value="" disabled {{ old('invoice_type') ? '' : 'selected' }}>Select Invoice Type</option>
                        <option value="sale" {{ old('invoice_type') == 'sale' ? 'selected' : '' }}>Sale Invoice</option>
                        <option value="debit" {{ old('invoice_type') == 'debit' ? 'selected' : '' }}>Debit Note</option>
                    </select>
                </div>

                <!-- Invoice Reference No -->
                <div class="col-md-4">
                    <label class="form-label">Invoice Reference No</label>
                    <input type="text" name="invoice_reference_no" class="form-control" value="{{ old('invoice_reference_no') }}" placeholder="Invoice Reference No">
                </div>
            </div>

            <!-- Load from Customer (hidden by default, shown if customers exist) -->
            @if($customers->isNotEmpty())
            <div class="row g-3 mb-4">
                <div class="col-md-12">
                    <label class="form-label">Load from Customer</label>
                    <select id="customerSelect" class="form-select">
                        <option value="">— Select —</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" data-ntn="{{ $c->ntn_cnic }}" data-name="{{ $c->business_name }}" data-address="{{ $c->address }}" data-province="{{ $c->province }}" data-strn="{{ $c->strn }}" data-registration="{{ $c->registration_type }}">{{ $c->business_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            @endif

            <!-- Item Details Section -->
            <h5 class="mb-3 mt-4" style="font-weight: 600;">Item Details</h5>

            <!-- Item Details Row -->
            <div class="row g-3 mb-4">
                <!-- Item (from master) -->
                <div class="col-md-3">
                    <label class="form-label">Item (from master)</label>
                    <select id="itemMaster" class="form-select">
                        <option value="" disabled selected>Select Item (from master)</option>
                        <option value="Goods at standard rate (default)">Goods at standard rate (default)</option>
                        <option value="Goods at Reduced Rate">Goods at Reduced Rate</option>
                        <option value="Goods at zero-rate">Goods at zero-rate</option>
                        <option value="Petroleum Products">Petroleum Products</option>
                        <option value="Electricity Supply to Retailers">Electricity Supply to Retailers</option>
                        <option value="SIM">SIM</option>
                        <option value="Gas to CNG stations">Gas to CNG stations</option>
                        @foreach($items as $item)
                            @if(!in_array($item->name, ['Goods at standard rate (default)', 'Goods at Reduced Rate', 'Goods at zero-rate', 'Petroleum Products', 'Electricity Supply to Retailers', 'SIM', 'Gas to CNG stations']))
                                <option value="{{ $item->id }}" data-description="{{ $item->description }}" data-hs="{{ $item->hs_code }}" data-uom="{{ $item->uom }}" data-price="{{ $item->sale_price }}" data-rate="{{ $item->rate }}">{{ $item->name }}</option>
                            @endif
                        @endforeach
                    </select>
                    <small class="text-muted">Optional. Select to prefill description, HS code, UOM and price; quantity and FBR fields are still required.</small>
                </div>

                <!-- HS Code -->
                <div class="col-md-2">
                    <label class="form-label">HS Code</label>
                    <select id="hsCode" class="form-select">
                        <option value="" disabled selected>Select HS Code</option>
                        <option value="8432.1010">8432.1010</option>
                        <option value="0304.7400">0304.7400</option>
                        <option value="8479.7900">8479.7900</option>
                        <option value="8415.8190">8415.8190</option>
                        <option value="8453.1000">8453.1000</option>
                        <option value="8417.1090">8417.1090</option>
                        <option value="9505.1000">9505.1000</option>
                        @foreach($hsCodes as $code)
                            @if(!in_array($code->hs_code, ['8432.1010','0304.7400','8479.7900','8415.8190','8453.1000','8417.1090','9505.1000']))
                                <option value="{{ $code->hs_code }}">{{ $code->hs_code }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <!-- Product Description -->
                <div class="col-md-3">
                    <label class="form-label">Product Description <span class="text-danger">*</span></label>
                    <input type="text" id="productDescription" class="form-control" placeholder="Product Description is required">
                </div>

                <!-- Rate (%) -->
                <div class="col-md-1">
                    <label class="form-label">Rate (%)</label>
                    <select id="ratePercent" class="form-select">
                        <option value="" disabled selected>Select Rate (%)</option>
                        <option value="18">18</option>
                        <option value="12">12</option>
                        <option value="5">5</option>
                        <option value="0">0</option>
                    </select>
                </div>

                <!-- UoM -->
                <div class="col-md-1">
                    <label class="form-label">UoM</label>
                    <select id="uom" class="form-select">
                        <option value="" disabled selected>Select UoM</option>
                        <option value="PCS">PCS</option>
                        <option value="KG">KG</option>
                        <option value="LTR">LTR</option>
                        <option value="MTR">MTR</option>
                        <option value="BOX">BOX</option>
                    </select>
                </div>

                <!-- Quantity -->
                <div class="col-md-1">
                    <label class="form-label">Quantity <span class="text-danger">*</span></label>
                    <input type="number" id="quantity" class="form-control" value="1" min="0" step="1" placeholder="Quantity is required">
                </div>

                <!-- Price/Unit -->
                <div class="col-md-1">
                    <label class="form-label">Price/Unit</label>
                    <input type="number" id="priceUnit" class="form-control" step="0.01" placeholder="0.00">
                </div>
            </div>

            <!-- FBR Fields Row -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Value of Sales Excl. ST <span class="text-danger">*</span></label>
                    <input type="text" id="valueSalesExcl" class="form-control" placeholder="Value is required" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">ST withheld at Source</label>
                    <input type="text" id="stWithheld" class="form-control" placeholder="0.00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fixed / notified value or Retail Price</label>
                    <input type="text" id="fixedRetailPrice" class="form-control" placeholder="0.00">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Total Sales Value <span class="text-danger">*</span></label>
                    <input type="text" id="totalSalesValue" class="form-control" placeholder="Total Sales Value is required" readonly>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">SRO / Schedule No</label>
                    <input type="text" id="sroSchedule" class="form-control" placeholder="SRO / Schedule No">
                </div>
                <div class="col-md-3">
                    <label class="form-label">SRO Item Sr. No</label>
                    <input type="text" id="sroItemSr" class="form-control" placeholder="SRO Item Sr. No">
                </div>
                <div class="col-md-6 text-end">
                    <button type="button" class="btn btn-warning" id="addLineBtn">Add Item</button>
                </div>
            </div>

            <!-- Lines Table -->
            <div class="mt-4">
                <div class="table-responsive">
                    <table class="table table-striped table-sm table-hover" id="linesTable" style="margin-bottom: 0;">
                        <thead style="background: linear-gradient(135deg, #002efc 0%, #764ba2 100%); color: #fff;">
                            <tr>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">Qty</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">Price/Unit</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">Value of Sales Excl. ST</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">Sales Tax</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">Fixed/Retail Price</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">ST withheld at Source</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">Extra Tax</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">Further Tax</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">Fed Payable</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">Discount</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">Total Sales Value</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">SRO / Schedule No</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem;">Item Sr. No</th>
                                <th style="font-weight: 600; padding: 1rem 0.75rem; text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 0.85rem;">
                            <!-- Dynamic rows will be added here -->
                            <tr>
                                <td colspan="14" class="text-center text-muted py-4" style="font-style: italic;">No items added yet. Click "Add Item" to begin.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div id="lineItemsHidden"></div>
            </div>

            <!-- Footer Buttons -->
            <div class="mt-4 text-end d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-outline-secondary" id="previewInvoiceBtn">Preview Invoice</button>
                <button type="submit" name="action" value="draft" class="btn btn-outline-danger">Save as Draft</button>
                <button type="submit" name="action" value="submit" class="btn btn-ip-primary">Submit Invoice</button>
            </div>
        </form>
    </div>
</div>

<!-- Important Notice Modal -->
<div class="modal fade" id="importantNoticeModal" tabindex="-1" aria-labelledby="importantNoticeModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 2px solid #dc3545;">
                <h5 class="modal-title" id="importantNoticeModalLabel" style="color: #dc3545; font-weight: 700;">
                    <i class="fas fa-exclamation-triangle me-2"></i>Important Notice
                </h5>
            </div>
            <div class="modal-body">
                <p class="mb-3" style="font-weight: 500; color: #1e2a4a;">Please review your invoice details carefully before proceeding.</p>
                <ol style="padding-left: 1.2rem; line-height: 1.8;">
                    <li>Invoices <strong>cannot be edited or cancelled</strong> once submitted.</li>
                    <li>Verify all selections, values, and calculations thoroughly.</li>
                    <li>Ensure the data accurately reflects your business context.</li>
                    <li>If you detect any discrepancies, <strong>do not submit the invoice</strong>—contact our support team for assistance.</li>
                </ol>
            </div>
            <div class="modal-footer" style="border-top: none; justify-content: center;">
                <button type="button" class="btn btn-ip-primary" id="understandBtn" style="padding: 0.6rem 3rem; font-weight: 600;">I Understand</button>
            </div>
        </div>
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
        .btn-outline-danger { padding: 0.6rem 2rem; border-radius: 8px; }
        .btn-warning { padding: 0.6rem 2rem; border-radius: 8px; }
        h5 { color: #1e2a4a; }
        .table th { font-size: 0.85rem; font-weight: 600; }
        .table td { font-size: 0.85rem; vertical-align: middle; }
        .text-muted { font-size: 0.8rem; }
        .modal-content { border-radius: 12px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.2); }
        .modal-header { padding: 1.5rem 2rem; }
        .modal-body { padding: 1.5rem 2rem; }
        .modal-footer { padding: 0.5rem 2rem 2rem 2rem; }
        .modal-body ol li strong { color: #dc3545; }
    </style>
@endpush

@push('scripts')
<script>
    // Show modal when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Check if modal was already shown in this session
        if (!sessionStorage.getItem('invoiceNoticeShown')) {
            const modal = new bootstrap.Modal(document.getElementById('importantNoticeModal'));
            modal.show();
        }
    });

    // Handle "I Understand" button
    document.getElementById('understandBtn').addEventListener('click', function() {
        sessionStorage.setItem('invoiceNoticeShown', 'true');
        const modal = bootstrap.Modal.getInstance(document.getElementById('importantNoticeModal'));
        modal.hide();
    });

    let lineIndex = 0;
    const tbody = document.querySelector('#linesTable tbody');
    const hidden = document.getElementById('lineItemsHidden');

    // Auto-calculate Value of Sales Excl. ST and Total Sales Value
    document.getElementById('quantity').addEventListener('input', calculateTotals);
    document.getElementById('priceUnit').addEventListener('input', calculateTotals);
    document.getElementById('ratePercent').addEventListener('change', calculateTotals);

    function calculateTotals() {
        const qty = parseFloat(document.getElementById('quantity').value) || 0;
        const price = parseFloat(document.getElementById('priceUnit').value) || 0;
        const rate = parseFloat(document.getElementById('ratePercent').value) || 0;
        const excl = qty * price;
        const tax = excl * (rate / 100);
        const total = excl + tax;
        document.getElementById('valueSalesExcl').value = excl.toFixed(2);
        document.getElementById('totalSalesValue').value = total.toFixed(2);
    }

    // Load from Customer
    document.getElementById('customerSelect')?.addEventListener('change', function() {
        const o = this.selectedOptions[0];
        if (!o.value) return;
        document.getElementById('buyer_ntn').value = o.dataset.ntn || '';
        document.getElementById('buyer_name').value = o.dataset.name || '';
        document.getElementById('buyer_address').value = o.dataset.address || '';
        document.getElementById('buyerProvince').value = o.dataset.province || '';
        document.querySelector('[name="buyer_strn"]').value = o.dataset.strn || '';
        document.querySelector('[name="buyer_registration_type"]').value = o.dataset.registration || '';
    });

    // Item Master selection
    document.getElementById('itemMaster').addEventListener('change', function() {
        const o = this.selectedOptions[0];
        if (!o.value || !o.dataset.description) return;
        document.getElementById('productDescription').value = o.dataset.description || '';
        document.getElementById('hsCode').value = o.dataset.hs || '';
        document.getElementById('uom').value = o.dataset.uom || '';
        document.getElementById('priceUnit').value = o.dataset.price || '';
        document.getElementById('ratePercent').value = o.dataset.rate || '';
        calculateTotals();
    });

    // HS Code selection
    document.getElementById('hsCode').addEventListener('change', function() {
        // Just updates the HS code field, no other action needed
    });

    // Add Item Button
    document.getElementById('addLineBtn').onclick = function() {
        const desc = document.getElementById('productDescription').value.trim();
        const qty = parseFloat(document.getElementById('quantity').value) || 0;
        const price = parseFloat(document.getElementById('priceUnit').value) || 0;
        const rate = parseFloat(document.getElementById('ratePercent').value) || 0;
        const uom = document.getElementById('uom').value;
        const hs = document.getElementById('hsCode').value;
        const stWithheld = parseFloat(document.getElementById('stWithheld').value) || 0;
        const fixedRetailPrice = parseFloat(document.getElementById('fixedRetailPrice').value) || 0;
        const sroSchedule = document.getElementById('sroSchedule').value || '—';
        const sroItemSr = document.getElementById('sroItemSr').value || '—';

        const excl = qty * price;
        const tax = excl * (rate / 100);
        const total = excl + tax;

        if (!desc) {
            alert('Product Description is required.');
            return;
        }

        if (qty <= 0) {
            alert('Quantity is required and must be greater than 0.');
            return;
        }

        if (excl <= 0) {
            alert('Value of Sales Excl. ST is required and must be greater than 0.');
            return;
        }

        if (total <= 0) {
            alert('Total Sales Value is required and must be greater than 0.');
            return;
        }

        // Remove empty placeholder row
        const emptyRow = tbody.querySelector('tr td[colspan="14"]');
        if (emptyRow) {
            emptyRow.closest('tr').remove();
        }

        const i = lineIndex++;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td style="padding: 0.75rem; vertical-align: middle;">${qty}</td>
            <td style="padding: 0.75rem; vertical-align: middle;">₨${price.toFixed(2)}</td>
            <td style="padding: 0.75rem; vertical-align: middle;">₨${excl.toFixed(2)}</td>
            <td style="padding: 0.75rem; vertical-align: middle;">₨${tax.toFixed(2)}</td>
            <td style="padding: 0.75rem; vertical-align: middle;">₨${fixedRetailPrice.toFixed(2)}</td>
            <td style="padding: 0.75rem; vertical-align: middle;">₨${stWithheld.toFixed(2)}</td>
            <td style="padding: 0.75rem; vertical-align: middle;">₨0.00</td>
            <td style="padding: 0.75rem; vertical-align: middle;">₨0.00</td>
            <td style="padding: 0.75rem; vertical-align: middle;">₨0.00</td>
            <td style="padding: 0.75rem; vertical-align: middle;">₨0.00</td>
            <td style="padding: 0.75rem; vertical-align: middle;">₨${total.toFixed(2)}</td>
            <td style="padding: 0.75rem; vertical-align: middle;">${sroSchedule}</td>
            <td style="padding: 0.75rem; vertical-align: middle;">${sroItemSr}</td>
            <td style="padding: 0.75rem; text-align: center; vertical-align: middle;">
                <button type="button" class="btn btn-sm btn-outline-danger remove-line" style="padding: 0.25rem 0.5rem; border-radius: 4px;">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);

        // Hidden fields for form submission
        [
            ['product_description', desc],
            ['hs_code', hs],
            ['rate', rate],
            ['uom', uom],
            ['quantity', qty],
            ['price_per_unit', price],
            ['value_sales_excl_st', excl],
            ['sales_tax', tax],
            ['total_sales_value', total],
            ['st_withheld_at_source', stWithheld],
            ['fixed_retail_price', fixedRetailPrice],
            ['sro_schedule_no', sroSchedule],
            ['sro_item_sr_no', sroItemSr]
        ].forEach(([f, v]) => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = `line_items[${i}][${f}]`;
            inp.value = v;
            hidden.appendChild(inp);
        });

        // Clear fields
        document.getElementById('productDescription').value = '';
        document.getElementById('hsCode').value = '';
        document.getElementById('quantity').value = 1;
        document.getElementById('priceUnit').value = '';
        document.getElementById('valueSalesExcl').value = '';
        document.getElementById('totalSalesValue').value = '';
        document.getElementById('stWithheld').value = '';
        document.getElementById('fixedRetailPrice').value = '';
        document.getElementById('sroSchedule').value = '';
        document.getElementById('sroItemSr').value = '';
        document.getElementById('ratePercent').value = '';
        document.getElementById('uom').value = '';
        calculateTotals();
    };

    // Remove line item
    tbody.addEventListener('click', function(e) {
        if (e.target.closest('.remove-line')) {
            e.target.closest('tr').remove();
            // Show empty placeholder if no items left
            if (tbody.children.length === 0) {
                const emptyTr = document.createElement('tr');
                emptyTr.innerHTML = '<td colspan="14" class="text-center text-muted py-4" style="font-style: italic;">No items added yet. Click "Add Item" to begin.</td>';
                tbody.appendChild(emptyTr);
            }
        }
    });

    // Preview Invoice
    document.getElementById('previewInvoiceBtn').onclick = function() {
        alert('Preview Invoice - This would open a preview modal or page.');
    };

    // Form validation
    document.getElementById('invoiceForm').onsubmit = function(e) {
        if (!tbody.children.length) {
            e.preventDefault();
            alert('Add at least one line item.');
            return false;
        }
        return true;
    };

    // Initialize calculation
    calculateTotals();
</script>
@endpush
@endsection