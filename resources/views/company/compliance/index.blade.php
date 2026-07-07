@extends('layouts.invoicing-pro')

@section('title', 'Compliance Instructions')

@section('content')
<div class="ip-card">
    <div class="ip-card-body">
        <h4 class="ip-page-title mb-4"><i class="bi bi-shield-check text-primary"></i> Important Disclaimer & Compliance Information</h4>

        <h6 class="text-danger"><i class="bi bi-exclamation-triangle"></i> Disclaimer of Liability</h6>
        <p class="small">This platform facilitates invoice submissions to Pakistan's FBR IRIS Portal. We are not liable for incorrect data entry, changes in tax law, or system outages beyond our control.</p>
        <ul class="small">
            <li>Incorrect buyer or item data submitted by the user</li>
            <li>Changes in FBR regulations or tax rates</li>
            <li>IRIS portal downtime or connectivity issues</li>
        </ul>

        <h6 class="text-warning mt-4">Customer Responsibilities & Obligations</h6>
        <p class="small">You are responsible for the accuracy of HS codes, tax amounts, and buyer details. Always verify invoice data before submission. If no FBR response is received, wait <span class="badge bg-dark">48 hours</span> before re-attempting to avoid duplicate invoice risk.</p>

        <h6 class="text-info mt-4">Excel Upload Guidelines</h6>
        <p class="small">Formulas are not allowed in upload files. Enter amounts without commas.</p>
        <div class="bg-light rounded p-3 small">
            <span class="text-danger">✗ 100,000 (Invalid)</span> &nbsp; <span class="text-success">✓ 100000 (Valid)</span>
        </div>

        <h6 class="mt-4"><i class="bi bi-pin-angle"></i> IRIS / FBR Integration Limitations</h6>
        <p class="small mb-0">Real-time dependency on FBR systems. Availability subject to government infrastructure. Regulatory changes may require platform updates.</p>

        <div class="alert alert-danger mt-4 mb-0 small">
            <strong>Legal Notice:</strong> Invoicing Pro is a technology provider only and does not provide tax or legal advice. Consult a qualified tax professional for compliance matters.
        </div>
    </div>
</div>
@endsection
