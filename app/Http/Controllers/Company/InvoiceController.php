<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $company = auth('company')->user();

        $invoices = $company->invoices()
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return view('company.account.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);
        $invoice->load(['subscriptionPlan', 'payment']);

        return view('company.account.invoices.show', compact('invoice'));
    }

    public function download(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);
        $invoice->load(['company', 'subscriptionPlan']);

        $pdf = Pdf::loadView('company.account.invoices.pdf', compact('invoice'));

        return $pdf->download($invoice->invoice_number . '.pdf');
    }

    protected function authorizeInvoice(Invoice $invoice): void
    {
        if ($invoice->company_id !== auth('company')->id()) {
            abort(403);
        }
    }
}
