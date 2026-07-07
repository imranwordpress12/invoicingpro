<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\BillingService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(protected BillingService $billingService) {}

    public function index(Request $request)
    {
        $company = auth('company')->user();

        $payments = $company->payments()
            ->with('invoice')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return view('company.payments.index', compact('payments'));
    }

    public function create(Invoice $invoice)
    {
        if ($invoice->company_id !== auth('company')->id() || $invoice->isPaid()) {
            abort(403);
        }

        return view('company.payments.create', compact('invoice'));
    }

    public function store(Request $request, Invoice $invoice)
    {
        if ($invoice->company_id !== auth('company')->id() || $invoice->isPaid()) {
            abort(403);
        }

        $data = $request->validate([
            'gateway' => ['required', 'string'],
            'transaction_id' => ['nullable', 'string'],
        ]);

        $this->billingService->processPayment($invoice, $data);

        return redirect()->route('company.payments.index')->with('success', 'Payment processed successfully.');
    }

    public function export()
    {
        $company = auth('company')->user();
        $payments = $company->payments()->with('invoice')->latest()->get();

        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="payments.csv"'];

        return response()->stream(function () use ($payments) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Reference', 'Invoice', 'Amount', 'Status', 'Paid At']);

            foreach ($payments as $payment) {
                fputcsv($handle, [
                    $payment->reference_number,
                    $payment->invoice?->invoice_number,
                    $payment->amount,
                    $payment->status,
                    $payment->paid_at?->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
