<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; margin: 40px; }
        .header { border-bottom: 2px solid #065f46; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { color: #065f46; margin: 0 0 5px; font-size: 24px; }
        .meta { margin-bottom: 30px; }
        .meta td { padding: 3px 0; vertical-align: top; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.items th, table.items td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        table.items th { background: #f8f9fa; }
        .text-right { text-align: right; }
        .total-row td { font-weight: bold; font-size: 14px; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 10px; color: #666; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
        .badge-paid { background: #d1e7dd; color: #0f5132; }
        .badge-issued { background: #cfe2ff; color: #084298; }
    </style>
</head>
<body>
    <div class="header">
        <h1>INVOICE</h1>
        <strong>{{ $invoice->invoice_number }}</strong>
    </div>

    <table class="meta" width="100%">
        <tr>
            <td width="50%">
                <strong>Bill To:</strong><br>
                {{ $invoice->company->name }}<br>
                {{ $invoice->company->email }}<br>
                @if($invoice->company->address){{ $invoice->company->address }}<br>@endif
                @if($invoice->company->city){{ $invoice->company->city }}, {{ $invoice->company->state }} {{ $invoice->company->postal_code }}@endif
            </td>
            <td width="50%" class="text-right">
                <strong>Issue Date:</strong> {{ $invoice->issue_date?->format('M d, Y') }}<br>
                <strong>Due Date:</strong> {{ $invoice->due_date?->format('M d, Y') }}<br>
                <strong>Status:</strong> {{ ucfirst($invoice->status) }}
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">Tax</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    {{ $invoice->subscriptionPlan?->name ?? 'Subscription' }}
                    @if($invoice->billing_period_start && $invoice->billing_period_end)
                        ({{ \Carbon\Carbon::parse($invoice->billing_period_start)->format('M d') }} – {{ \Carbon\Carbon::parse($invoice->billing_period_end)->format('M d, Y') }})
                    @endif
                </td>
                <td class="text-right">${{ number_format($invoice->subtotal, 2) }}</td>
                <td class="text-right">${{ number_format($invoice->tax_amount, 2) }}</td>
                <td class="text-right">${{ number_format($invoice->total, 2) }}</td>
            </tr>
        </tbody>
        <tfoot>
            @if($invoice->discount > 0)
                <tr>
                    <td colspan="3" class="text-right">Discount</td>
                    <td class="text-right">-${{ number_format($invoice->discount, 2) }}</td>
                </tr>
            @endif
            <tr class="total-row">
                <td colspan="3" class="text-right">Amount Due</td>
                <td class="text-right">${{ number_format($invoice->total, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    @if($invoice->notes)
        <p><strong>Notes:</strong> {{ $invoice->notes }}</p>
    @endif

    <div class="footer">
        Thank you for your business. | {{ config('app.name') }}
    </div>
</body>
</html>
