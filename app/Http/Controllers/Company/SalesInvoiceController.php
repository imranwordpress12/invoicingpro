<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Item;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SalesInvoiceController extends Controller
{
    public function submitted(Request $request)
    {
        return $this->listing($request, ['submitted', 'successful', 'failed'], 'company.invoices.submitted', 'Submitted Invoices');
    }

    public function drafts(Request $request)
    {
        return $this->listing($request, ['draft'], 'company.invoices.drafts', 'Draft Invoice Management');
    }

    protected function listing(Request $request, array $statuses, string $routeName, string $title)
    {
        $company = auth('company')->user();

        $invoices = $company->salesInvoices()
            ->whereIn('status', $statuses)
            ->when($request->search, fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('invoice_reference_no', 'like', "%{$request->search}%")
                    ->orWhere('buyer_business_name', 'like', "%{$request->search}%")
                    ->orWhere('fbr_invoice_number', 'like', "%{$request->search}%")
                    ->orWhere('buyer_ntn_cnic', 'like', "%{$request->search}%");
            }))
            ->when($request->date_from, fn ($q) => $q->whereDate('invoice_date', '>=', $request->date_from))
            ->when($request->date_to, fn ($q) => $q->whereDate('invoice_date', '<=', $request->date_to))
            ->latest('invoice_date')
            ->paginate(15);

        $breadcrumbs = [
            ['label' => 'Invoices'],
            ['label' => 'Listing'],
        ];

        return view('company.invoices.listing', compact('invoices', 'title', 'routeName', 'breadcrumbs'));
    }

    public function create()
    {
        $company = auth('company')->user();
        $customers = $company->customers()->active()->orderBy('business_name')->get();
        $items = $company->items()->active()->orderBy('name')->get();

        $breadcrumbs = [
            ['label' => 'Invoices'],
            ['label' => 'Create Single Invoice'],
        ];

        return view('company.invoices.create', compact('customers', 'items', 'breadcrumbs'));
    }

    public function store(Request $request)
    {
        $company = auth('company')->user();

        $header = $request->validate([
            'buyer_ntn_cnic' => ['nullable', 'string'],
            'buyer_business_name' => ['required', 'string'],
            'buyer_address' => ['nullable', 'string'],
            'buyer_registration_type' => ['nullable', 'string'],
            'buyer_province' => ['nullable', 'string'],
            'buyer_strn' => ['nullable', 'string'],
            'invoice_date' => ['required', 'date'],
            'invoice_type' => ['required', 'in:sale,debit,credit'],
            'invoice_reference_no' => ['nullable', 'string'],
            'action' => ['required', 'in:draft,submit'],
            'line_items' => ['required', 'array', 'min:1'],
            'line_items.*.product_description' => ['required', 'string'],
            'line_items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'line_items.*.price_per_unit' => ['required', 'numeric', 'min:0'],
        ]);

        return DB::transaction(function () use ($company, $header, $request) {
            $invoice = $company->salesInvoices()->create([
                'invoice_reference_no' => $header['invoice_reference_no'] ?? 'REF-' . strtoupper(Str::random(8)),
                'invoice_type' => $header['invoice_type'],
                'invoice_date' => $header['invoice_date'],
                'status' => $header['action'] === 'submit' ? 'submitted' : 'draft',
                'buyer_ntn_cnic' => $header['buyer_ntn_cnic'],
                'buyer_business_name' => $header['buyer_business_name'],
                'buyer_address' => $header['buyer_address'],
                'buyer_registration_type' => $header['buyer_registration_type'],
                'buyer_province' => $header['buyer_province'],
                'buyer_strn' => $header['buyer_strn'],
                'submitted_at' => $header['action'] === 'submit' ? now() : null,
            ]);

            foreach ($request->input('line_items', []) as $line) {
                $calculated = SalesInvoiceItem::calculateFromInput($line);
                $invoice->lineItems()->create($calculated);
            }

            $invoice->recalculateTotals();

            if ($header['action'] === 'submit') {
                $invoice->update([
                    'status' => 'successful',
                    'fbr_invoice_number' => 'FBR-' . now()->format('Ymd') . '-' . str_pad($invoice->id, 6, '0', STR_PAD_LEFT),
                ]);
            }

            $route = $header['action'] === 'draft' ? 'company.invoices.drafts' : 'company.invoices.submitted';
            $message = $header['action'] === 'draft' ? 'Invoice saved as draft.' : 'Invoice submitted successfully.';

            return redirect()->route($route)->with('success', $message);
        });
    }

    public function bulk()
    {
        $breadcrumbs = [
            ['label' => 'Invoices'],
            ['label' => 'Bulk Invoicing'],
        ];

        return view('company.invoices.bulk', compact('breadcrumbs'));
    }

    public function bulkProcess(Request $request)
    {
        $request->validate(['invoice_file' => ['required', 'file', 'mimes:csv,txt,xlsx,xls', 'max:10240']]);

        return back()->with('success', 'File uploaded. Bulk processing will be available once FBR integration is configured.');
    }

    public function downloadTemplate()
    {
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="bulk-invoice-template.csv"'];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'invoice_key', 'buyer_ntn_cnic', 'buyer_business_name', 'buyer_address', 'invoice_date',
                'invoice_type', 'invoice_reference_no', 'product_description', 'hs_code', 'uom',
                'quantity', 'price_per_unit', 'rate',
            ]);
            fclose($handle);
        }, 200, $headers);
    }

    public function show(SalesInvoice $salesInvoice)
    {
        $this->authorizeInvoice($salesInvoice);
        $salesInvoice->load('lineItems');

        return view('company.invoices.show-fbr', compact('salesInvoice'));
    }

    protected function authorizeInvoice(SalesInvoice $invoice): void
    {
        if ($invoice->company_id !== auth('company')->id()) {
            abort(403);
        }
    }
}
