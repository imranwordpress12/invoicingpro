<?php

namespace App\Services;

use App\Models\SalesInvoice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FbrInvoiceService
{
    protected $fbrConfig = [
        'env' => 'sandbox',
        'endpoints' => [
            'sandbox' => 'https://gw.fbr.gov.pk/di_data/v1/di/postinvoicedata_sb',
        ]
    ];

    /**
     * Submit invoice to FBR API
     */
    public function submitInvoice(SalesInvoice $invoice, ?string $companyFbrTokenId): array
    {
        try {
            // Use company's token - must be provided
            if (!$companyFbrTokenId) {
                throw new \Exception('FBR token not configured for this company. Please set fbr_token_id in company settings.');
            }

            // Validate company FBR settings
            $validation = $this->validateCompanyFbrSettings($invoice->company);
            if (!$validation['valid']) {
                throw new \Exception($validation['message']);
            }

            $token = $companyFbrTokenId;
            $endpoint = $this->fbrConfig['endpoints']['sandbox'];

            // Build FBR payload from invoice data
            $payload = $this->buildPayload($invoice);

            // Log the payload being sent
            Log::channel('fbr_integration')->debug('FBR API Request', [
                'invoice_id' => $invoice->id,
                'payload' => $payload,
            ]);

            // Make API call to FBR
            $response = Http::withToken($token)
                ->timeout(30)
                ->post($endpoint, $payload);

            $responseData = $response->json();

            // Log the API call with full details
            Log::channel('fbr_integration')->info('FBR API Response', [
                'invoice_id' => $invoice->id,
                'status_code' => $response->status(),
                'response' => $responseData,
            ]);

            // Save response to database
            $invoice->update([
                'fbr_response' => json_encode($responseData),
            ]);

            // Check if response is successful
            if ($response->successful() && isset($responseData['invoiceNumber'])) {
                $invoice->update([
                    'status' => 'successful',
                    'fbr_invoice_number' => $responseData['invoiceNumber'] ?? null,
                ]);

                return [
                    'success' => true,
                    'message' => 'Invoice submitted successfully to FBR.',
                    'data' => $responseData,
                ];
            } else {
                $invoice->update([
                    'status' => 'failed',
                ]);

                // Extract error message from various possible formats
                $errorMessage = $this->extractErrorMessage($responseData);

                return [
                    'success' => false,
                    'message' => 'FBR submission failed: ' . $errorMessage,
                    'data' => $responseData,
                ];
            }
        } catch (\Exception $e) {
            Log::channel('fbr_integration')->error('FBR API Error', [
                'invoice_id' => $invoice->id,
                'error' => $e->getMessage(),
            ]);

            $invoice->update([
                'status' => 'failed',
                'fbr_response' => json_encode(['error' => $e->getMessage()]),
            ]);

            return [
                'success' => false,
                'message' => 'Error submitting invoice to FBR: ' . $e->getMessage(),
                'data' => null,
            ];
        }
    }

    /**
     * Build payload for FBR API
     */
    protected function buildPayload(SalesInvoice $invoice): array
    {
        $items = $invoice->lineItems()->get();

        return [
            'invoiceType' => $this->mapInvoiceType($invoice->invoice_type),
            'invoiceDate' => $invoice->invoice_date->format('Y-m-d'),
            'sellerNTNCNIC' => $invoice->company->fbr_ntn_number,
            'sellerBusinessName' => $invoice->company->business_name,
            'sellerProvince' => $invoice->company->state,
            'sellerAddress' => $invoice->company->address,
            'buyerNTNCNIC' => $invoice->buyer_ntn_cnic,
            'buyerBusinessName' => $invoice->buyer_business_name,
            'buyerProvince' => $invoice->buyer_province,
            'buyerAddress' => $invoice->buyer_address,
            'buyerRegistrationType' => $invoice->buyer_registration_type,
            'invoiceRefNo' => $invoice->invoice_reference_no,
            'items' => $items->map(fn($item) => [
                'hsCode' => $item->hs_code,
                'productDescription' => $item->product_description,
                'rate' => $item->rate . '%',
                'uoM' => $item->uom ?? 'Numbers, pieces, units',
                'quantity' => $item->quantity,
                'valueSalesExcludingST' => $item->value_sales_excl_st,
                'salesTaxApplicable' => $item->sales_tax,
                'furtherTax' => $item->further_tax ?? 0,
                'totalValues' => $item->total_sales_value,
                'fixedNotifiedValueOrRetailPrice' => $item->fixed_retail_price ?? 0,
                'salesTaxWithheldAtSource' => $item->st_withheld_at_source ?? 0,
                'extraTax' => $item->extra_tax ?? 0,
                'sroScheduleNo' => $item->sro_schedule_no ?? '',
                'fedPayable' => $item->fed_payable ?? 0,
                'discount' => $item->discount ?? 0,
                'saleType' => 'Goods at standard rate (default)',
                'sroItemSerialNo' => $item->sro_item_sr_no ?? '',
            ])->toArray(),
        ];
    }

    /**
     * Map invoice type to FBR format
     */
    protected function mapInvoiceType(string $type): string
    {
        return match ($type) {
            'sale' => 'Sale Invoice',
            'debit' => 'Debit Note',
            'credit' => 'Credit Note',
            default => 'Sale Invoice',
        };
    }

    /**
     * Extract error message from FBR API response
     */
    protected function extractErrorMessage(array $responseData): string
    {
        // Try common error field names
        if (isset($responseData['message'])) {
            return $responseData['message'];
        }
        if (isset($responseData['error'])) {
            return $responseData['error'];
        }
        if (isset($responseData['detail'])) {
            return $responseData['detail'];
        }
        if (isset($responseData['errors']) && is_array($responseData['errors'])) {
            $errors = array_values($responseData['errors']);
            if (is_string($errors[0])) {
                return $errors[0];
            }
            if (is_array($errors[0]) && isset($errors[0]['message'])) {
                return $errors[0]['message'];
            }
        }
        
        // If no specific error message found, show the full response
        return 'API Error: ' . json_encode($responseData);
    }

    /**
     * Validate company FBR settings before submission
     */
    protected function validateCompanyFbrSettings($company): array
    {
        // Check if FBR NTN number is configured
        if (!$company->fbr_ntn_number) {
            return [
                'valid' => false,
                'message' => 'Company FBR NTN number is not configured. Please set fbr_ntn_number in company settings.',
            ];
        }

        // Validate NTN format (7 digits for NTN or 13 digits for CNIC)
        $ntn = preg_replace('/[^0-9]/', '', $company->fbr_ntn_number);
        if (strlen($ntn) !== 7 && strlen($ntn) !== 13) {
            return [
                'valid' => false,
                'message' => "Invalid FBR NTN number format. Must be 7 digits (NTN) or 13 digits (CNIC). Currently: {$ntn}",
            ];
        }

        // Check if business name is configured
        if (!$company->business_name) {
            return [
                'valid' => false,
                'message' => 'Company business name is not configured. Please update company settings.',
            ];
        }

        // Check if province/state is configured
        if (!$company->state) {
            return [
                'valid' => false,
                'message' => 'Company province/state is not configured. Please update company settings.',
            ];
        }

        // Check if address is configured
        if (!$company->address) {
            return [
                'valid' => false,
                'message' => 'Company address is not configured. Please update company settings.',
            ];
        }

        return ['valid' => true];
    }
}
