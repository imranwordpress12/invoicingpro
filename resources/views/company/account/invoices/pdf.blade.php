<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; margin: 40px; }
        .header { border-bottom: 2px solid #1e2a4a; padding-bottom: 20px; margin-bottom: 30px; }
        table.items { width: 100%; border-collapse: collapse; }
        table.items th, table.items td { border: 1px solid #ddd; padding: 8px; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header"><h1>INVOICE</h1><strong>{{ $invoice->invoice_number }}</strong></div>
    <p><strong>Bill To:</strong> {{ $invoice->company->name }}</p>
    <p><strong>Total:</strong> ${{ number_format($invoice->total, 2) }}</p>
</body>
</html>
