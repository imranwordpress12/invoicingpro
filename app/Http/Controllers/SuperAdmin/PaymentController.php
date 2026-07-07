<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');

        $payments = Payment::with('company')
            ->when(in_array($status, ['pending', 'paid', 'refunded']), fn ($q) => $q->where('status', $status))
            ->when($request->search, fn ($q) => $q->where('reference_number', 'like', "%{$request->search}%")
                ->orWhereHas('company', fn ($q) => $q->where('business_name', 'like', "%{$request->search}%")))
            ->latest()
            ->paginate(15);

        $titles = [
            'pending' => 'Pending Payments',
            'paid' => 'Paid Payments',
            'refunded' => 'Refunded Payments',
        ];

        $breadcrumbs = [['label' => 'Company Payments'], ['label' => $titles[$status] ?? 'Payments']];

        return view('super-admin.payments.index', compact('payments', 'status', 'breadcrumbs'));
    }

    public function updateStatus(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => ['required', Rule::in(['pending', 'paid', 'refunded'])],
        ]);

        $payment->update([
            'status' => $request->status,
            'paid_at' => $request->status === 'paid' ? now() : $payment->paid_at,
        ]);

        return back()->with('success', 'Payment status updated.');
    }
}
