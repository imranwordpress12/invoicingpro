@extends('layouts.invoicing-pro')

@section('title', 'Bulk Invoicing')

@section('content')
<h4 class="ip-page-title mb-4">Bulk Invoicing</h4>

<div class="ip-card">
    <div class="ip-card-header d-flex justify-content-between align-items-center">
        <span>Bulk Invoice Upload</span>
        <a href="{{ route('company.invoices.template') }}" class="btn btn-sm btn-ip-primary"><i class="bi bi-download"></i> Download Template</a>
    </div>
    <div class="ip-card-body">
        <div class="alert alert-info small">
            Use long format: one row per item and same <strong>invoice_key</strong> for all items of the same invoice.
            Download the CSV template to get started.
        </div>
        <form method="POST" action="{{ route('company.invoices.bulk.process') }}" enctype="multipart/form-data">
            @csrf
            <div class="border border-2 border-dashed rounded-3 p-5 text-center mb-3" style="border-color:#f9a8d4!important">
                <i class="bi bi-cloud-upload fs-1 text-muted"></i>
                <p class="mb-2">Drag & drop your invoice file here or click to select</p>
                <p class="small text-muted">Accepted uploads: .csv, .xls, .xlsx</p>
                <input type="file" name="invoice_file" class="form-control mt-2" accept=".csv,.xls,.xlsx" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn px-4" style="background:#c4b5fd;border:none">Upload & Process</button>
            </div>
        </form>
    </div>
</div>
@endsection
