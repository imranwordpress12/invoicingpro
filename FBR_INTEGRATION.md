# FBR Invoice Integration Documentation

## Overview
This document outlines the FBR (Federal Board of Revenue) invoice submission integration for the Invoicing Pro application.

## Architecture

### Components

1. **FbrInvoiceService** (`app/Services/FbrInvoiceService.php`)
   - Handles all FBR API communication
   - Builds invoice payloads from database records
   - Manages API calls and response handling
   - Logs all interactions to `storage/logs/fbr_integration.log`

2. **SalesInvoiceController** (`app/Http/Controllers/Company/SalesInvoiceController.php`)
   - Accepts form submissions
   - Creates invoice records
   - Triggers FBR API submission when action is 'submit'
   - Handles error responses and redirects accordingly

3. **SalesInvoice Model** (`app/Models/SalesInvoice.php`)
   - Stores invoice data with FBR response tracking
   - Manages invoice statuses: `draft`, `submitted`, `successful`, `failed`
   - Fields: `fbr_invoice_number`, `fbr_response`

## Process Flow

```
Form Submission (action=submit)
    ↓
SalesInvoiceController::store()
    ↓
Create Draft Invoice in Database
    ↓
FbrInvoiceService::submitInvoice()
    ↓
Build FBR Payload from Invoice Data
    ↓
Make HTTP POST Request to FBR API
    ↓
Handle Response & Update Invoice Status
    ↓
Log Result to fbr_integration.log
    ↓
Redirect with Success/Error Message
```

## FBR API Configuration

Located in `routes/api.php`:

```php
'env' => 'sandbox', // or 'production'
'tokens' => [
    'sandbox' => '3d5efb11-41cb-3abd-aa91-ee947153720e',
],
'endpoints' => [
    'sandbox' => 'https://gw.fbr.gov.pk/di_data/v1/di/postinvoicedata_sb',
]
```

## Company FBR Token

The `Company` model has a `fbr_token_id` field that stores each company's unique FBR authentication token. This is used in preference to the default sandbox token.

### Set Company FBR Token

```php
// In Company Settings
$company->update([
    'fbr_token_id' => 'your-actual-fbr-token-here',
]);
```

## Invoice Submission Flow

### 1. Form Submission (Create Invoice)

```html
<form method="POST" action="{{ route('company.invoices.store') }}">
    @csrf
    <!-- Invoice Details -->
    <input type="hidden" name="action" value="submit"> <!-- or "draft" -->
    <!-- Line Items -->
    <button type="submit" name="action" value="submit">Submit Invoice</button>
</form>
```

### 2. Controller Processing

```php
if ($header['action'] === 'submit') {
    $fbrService = new FbrInvoiceService();
    $fbrResult = $fbrService->submitInvoice($invoice, $company->fbr_token_id);
    
    if (!$fbrResult['success']) {
        return redirect()->route('company.invoices.drafts')
            ->with('error', $fbrResult['message']);
    }
}
```

### 3. API Communication

The service builds a payload with:
- Invoice header (type, date, seller/buyer info)
- Line items (product details, quantities, tax calculations)
- Company tax information
- Item-level tax breakdowns

### 4. Response Handling

**Success Response:**
```json
{
    "invoiceNumber": "FBR-123456",
    "status": "Success",
    "data": { ... }
}
```

**Error Response:**
```json
{
    "error": "Error message",
    "status": "Failed"
}
```

## Invoice Statuses

| Status | Description |
|--------|-------------|
| `draft` | Invoice saved but not submitted to FBR |
| `submitted` | Invoice being processed by FBR |
| `successful` | FBR accepted the invoice |
| `failed` | FBR rejected the invoice |

## Database Schema

### sales_invoices table

```sql
- fbr_invoice_number (nullable) - Invoice number assigned by FBR
- fbr_response (text, nullable) - JSON response from FBR API
- status (enum) - Current invoice status
- submitted_at (timestamp, nullable) - When submitted to FBR
```

### sales_invoice_items table

All required fields for FBR:
- `hs_code` - Product HS code
- `product_description` - Item description
- `quantity` - Quantity sold
- `rate` - Tax rate percentage
- `value_sales_excl_st` - Value excluding sales tax
- `sales_tax` - Calculated sales tax
- `further_tax` - Further tax (if applicable)
- `fixed_retail_price` - If applicable
- `st_withheld_at_source` - ST withheld
- `extra_tax` - Extra tax amount
- `fed_payable` - FED payable amount
- `discount` - Discount amount
- `total_sales_value` - Total value including tax
- `sro_schedule_no` - SRO schedule number
- `sro_item_sr_no` - SRO item serial number

## Logging

All FBR API interactions are logged to `storage/logs/fbr_integration.log`:

```
[2026-07-16 10:30:45] invoicing-pro.INFO: FBR API Call
{"invoice_id":1,"status_code":200,"response":{...}}

[2026-07-16 10:30:46] invoicing-pro.ERROR: FBR API Error
{"invoice_id":1,"error":"Connection timeout"}
```

## Error Handling

1. **Validation Errors** - Form validation fails, user redirected with errors
2. **Database Errors** - Transaction rolled back, error logged
3. **API Timeout** - Caught and logged, invoice marked as failed
4. **Invalid Response** - Parsed and logged, appropriate error message shown
5. **Network Errors** - Exception caught, error message displayed

## Security

1. **Token Storage** - FBR tokens encrypted using Laravel's encryption
2. **HTTPS** - All API calls use HTTPS with SSL verification
3. **Database** - Response data stored with proper escaping
4. **Logging** - Sensitive data (tokens) not logged in plain text

## Testing

### Manual Testing

Visit `/fbr/invoice/post/SN001` to test FBR API connectivity (sandbox)

### Test Scenarios

Available sandbox scenarios in `routes/api.php`:
- `SN001` - Standard sale invoice
- `SN026` - Zero-rated goods
- etc.

## Troubleshooting

### Invoice Not Submitting

1. Check `fbr_token_id` is set in company settings
2. Verify form validation errors in browser console
3. Check `storage/logs/fbr_integration.log` for API errors
4. Test API connectivity: `/fbr/invoice/post/SN001`

### FBR API Returns Error

1. Verify invoice data completeness
2. Check buyer/seller information accuracy
3. Validate HS codes are correct
4. Ensure tax rates are in valid range (0-100%)

### Response Not Being Saved

1. Check database disk space
2. Verify `fbr_response` field is properly configured
3. Check database user permissions
4. Review application logs for DB errors

## Configuration

### Environment Variables

```env
LOG_LEVEL=debug
LOG_CHANNEL=stack
```

### Logging Configuration

Edit `config/logging.php` to adjust FBR integration logging:

```php
'fbr_integration' => [
    'driver' => 'daily',
    'path' => storage_path('logs/fbr_integration.log'),
    'level' => env('LOG_LEVEL', 'debug'),
    'days' => 30,
]
```

## API Reference

### FBR Payload Structure

```php
[
    'invoiceType' => 'Sale Invoice|Debit Note|Credit Note',
    'invoiceDate' => 'Y-m-d format',
    'sellerNTNCNIC' => '7-digit NTN',
    'sellerBusinessName' => 'Company business name',
    'sellerProvince' => 'Province code',
    'sellerAddress' => 'Address',
    'buyerNTNCNIC' => 'Buyer identifier',
    'buyerBusinessName' => 'Buyer name',
    'buyerProvince' => 'Province code',
    'buyerAddress' => 'Address',
    'buyerRegistrationType' => 'Registered|Unregistered',
    'invoiceRefNo' => 'Reference number',
    'items' => [
        [
            'hsCode' => 'HS code',
            'productDescription' => 'Description',
            'rate' => 'Tax rate %',
            'quantity' => 'Quantity',
            'valueSalesExcludingST' => 'Value excluding tax',
            'salesTaxApplicable' => 'Calculated tax',
            // ... other tax fields
        ]
    ]
]
```

## Support

For FBR API documentation and support:
- FBR IRIS Portal: https://iris.fbr.gov.pk/
- Technical Support: support@fbr.gov.pk
