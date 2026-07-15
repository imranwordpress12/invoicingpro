@extends('layouts.invoicing-pro')

@section('title', 'Compliance Instructions')

@section('content')
<div class="ip-card">
    <div class="ip-card-body">
        <h4 class="ip-page-title mb-4"><i class="bi bi-shield-check text-primary"></i> Important Disclaimer & Compliance Information</h4>

        <h6 class="text-danger"><i class="bi bi-exclamation-triangle"></i> Disclaimer of Liability</h6>
        <p class="small">Invoicing Pro is a digital invoicing facilitation platform that enables customers to prepare and submit invoices to Pakistan's FBR IRIS Portal based on data provided by the user.</p>
        <p class="small">While we strive to ensure accuracy, system stability, and compliance based on our best understanding of prevailing FBR regulations, Invoicing Pro does not guarantee error-free submission, acceptance, or validation by the IRIS system.</p>
        <p class="small mb-0">Invoicing Pro shall not be held liable for any direct or indirect loss, penalty, tax implication, business disruption, or legal consequence arising due to:</p>
        <ul class="small">
            <li>Incorrect, incomplete, or misleading data entered by the user</li>
            <li>Changes in FBR laws, rules, validations, or IRIS behavior</li>
            <li>Delays, failures, or outages of IRIS or government systems</li>
        </ul>

        <h6 class="text-warning mt-4">Customer Responsibilities & Obligations</h6>
        <p class="small"><strong>Accuracy of Data:</strong> All invoice data including values, tax amounts, buyer/seller details, HS codes, classifications, and descriptions are entirely the responsibility of the customer.</p>
        <p class="small"><strong>Final Verification:</strong> Once an invoice is submitted to IRIS, it cannot be edited, reversed, or cancelled. Customers must review all details carefully before submission.</p>
        <p class="small mb-0"><strong>Duplicate Invoice Risk:</strong></p>
        <ul class="small">
            <li>If IRIS returns a valid failure reason, the invoice is considered not submitted.</li>
            <li>If no meaningful response is received, customers must verify directly on IRIS and wait at least <span class="badge bg-dark">48 hours</span> before reattempting submission.</li>
            <li>Invoicing Pro shall not be responsible for duplicate invoices caused by premature re-submission.</li>
        </ul>

        <h6 class="text-info mt-4">Excel Upload Guidelines</h6>
        <p class="small">Formulas are not allowed — only static values. Amounts must be entered without commas.</p>
        <div class="bg-light rounded p-3 small">
            <span class="text-danger">✗ 100,000 (Invalid)</span> &nbsp; <span class="text-success">✓ 100000 (Valid)</span>
        </div>

        <h6 class="mt-4"><i class="bi bi-pin-angle"></i> IRIS / FBR Integration Limitations</h6>
        <p class="small"><strong>Real-Time Dependency:</strong> Certain selectable values (e.g., registration status, tax profiles) are fetched in real time from IRIS and may be delayed due to government system latency.</p>
        <p class="small"><strong>System Availability:</strong> Any outage, throttling, timeout, or validation error originating from IRIS is beyond the control and liability of Invoicing Pro.</p>
        <p class="small mb-0"><strong>Regulatory Changes:</strong> FBR may update invoicing rules, formats, or validations at any time. Customers remain solely responsible for compliance with current laws and notifications.</p>

        <div class="alert alert-danger mt-4 mb-0 small">
            <strong>Legal Notice:</strong> Invoicing Pro acts solely as a technology service provider and does not provide tax, legal, or financial advice. Customers are strongly advised to consult their tax or legal advisors. Use of this platform constitutes acceptance of this disclaimer.
        </div>
    </div>
</div>
@endsection
