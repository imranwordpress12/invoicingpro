<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

// =========================================================================
// 1. GLOBAL FBR GATEWAY CONFIGURATION
// =========================================================================
$fbrConfig = [
    'env' => 'sandbox', // Options: 'sandbox' or 'production'
    
    'seller' => [
        'ntn'           => '4515520', // Your 7-digit PRAL NTN
        'business_name' => 'Test Seller Ltd',
        'province'      => 'PUNJAB',
        'address'       => 'Lahore',
    ],
    
    'tokens' => [
        'sandbox'    => '3d5efb11-41cb-3abd-aa91-ee947153720e',
        // 'production' => 'YOUR_LIVE_PRODUCTION_TOKEN_HERE',
    ],
    
    'endpoints' => [
        'sandbox'    => 'https://gw.fbr.gov.pk/di_data/v1/di/postinvoicedata_sb',
        'validate_sb' => 'https://gw.fbr.gov.pk/di_data/v1/di/validateinvoicedata_sb',
        // 'production' => 'https://gw.fbr.gov.pk/di_data/v1/di/postinvoicedata',
        // 'validate_prod' => 'https://gw.fbr.gov.pk/di_data/v1/di/validateinvoicedata',
        'provinces'  => 'https://gw.fbr.gov.pk/pdi/v1/provinces',
    ]
];

// =========================================================================
// 2. DYNAMIC ROUTE METHODS
// =========================================================================

// --- A. POST INVOICE (With Dynamic Sandbox Scenario Selector) ---
// Test by visiting: https://invoice-v1.test/fbr/invoice/post/SN026 or /SN001
Route::get('/fbr/invoice/post/{scenario?}', function ($scenario = 'SN001') use ($fbrConfig) {
    
    $currentEnv = $fbrConfig['env'];
    $activeToken = $fbrConfig['tokens'][$currentEnv];
    $apiUrl = $fbrConfig['endpoints'][$currentEnv];

    // Dynamic Financial Calculations
    $quantity = 1.0000;
    $valueSalesExcludingST = 1000.00;
    $taxRatePercent = 18; // 18% standard rate
    
    $salesTaxApplicable = round(($valueSalesExcludingST * ($taxRatePercent / 100)), 2);
    $furtherTax = ($fbrConfig['seller']['ntn'] === 'unregistered') ? round(($valueSalesExcludingST * 0.04), 2) : 0.00; // 4% if applicable
    $totalValues = $valueSalesExcludingST + $salesTaxApplicable + $furtherTax;

    $payload = [
        "invoiceType"           => "Sale Invoice",
        "invoiceDate"           => date('Y-m-d'), // Always sets current real-time date
        "sellerNTNCNIC"         => $fbrConfig['seller']['ntn'],
        "sellerBusinessName"    => $fbrConfig['seller']['business_name'],
        "sellerProvince"        => $fbrConfig['seller']['province'],
        "sellerAddress"         => $fbrConfig['seller']['address'],
        
        "buyerNTNCNIC"          => "1000000000000",
        "buyerBusinessName"     => "Test Buyer Unregistered",
        "buyerProvince"         => "SINDH",
        "buyerAddress"          => "Karachi",
        "buyerRegistrationType" => "Unregistered",
        "invoiceRefNo"          => "",
        "scenarioId"            => strtoupper($scenario), // Picks dynamic variant safely from URL string
        
        "items" => [
            [
                "hsCode"                          => "0101.2100",
                "productDescription"              => "Dynamic Computation Item",
                "rate"                            => $taxRatePercent . "%",
                "uoM"                             => "Numbers, pieces, units",
                "quantity"                        => $quantity,
                "valueSalesExcludingST"           => $valueSalesExcludingST,
                "salesTaxApplicable"              => $salesTaxApplicable, // Computed dynamically
                "furtherTax"                      => $furtherTax,         // Computed dynamically
                "totalValues"                     => $totalValues,        // Computed dynamically
                "fixedNotifiedValueOrRetailPrice" => 0.00,
                "salesTaxWithheldAtSource"        => 0.00,
                "extraTax"                        => 0.00,
                "sroScheduleNo"                   => "",
                "fedPayable"                      => 0.00,
                "discount"                        => 0.00,
                "saleType"                        => "Goods at standard rate (default)",
                "sroItemSerialNo"                 => ""
            ]
        ]
    ];

    $response = Http::withToken($activeToken)->post($apiUrl, $payload);
    return $response->json();
});

// --- B. VALIDATE INVOICE GATEWAY ---
Route::get('/fbr/invoice/validate/{scenario?}', function ($scenario = 'SN001') use ($fbrConfig) {
    $currentEnv = $fbrConfig['env'];
    $activeToken = $fbrConfig['tokens'][$currentEnv];
    $apiUrl = ($currentEnv === 'sandbox') ? $fbrConfig['endpoints']['validate_sb'] : $fbrConfig['endpoints']['validate_prod'];

    // Basic mirror validation object using global parameters 
    $payload = [
        "invoiceType"           => "Sale Invoice",
        "invoiceDate"           => date('Y-m-d'),
        "sellerNTNCNIC"         => $fbrConfig['seller']['ntn'],
        "sellerBusinessName"    => $fbrConfig['seller']['business_name'],
        "sellerProvince"        => $fbrConfig['seller']['province'],
        "sellerAddress"         => $fbrConfig['seller']['address'],
        "buyerNTNCNIC"          => "1234567",
        "buyerBusinessName"     => "Test Buyer",
        "buyerProvince"         => "SINDH",
        "buyerAddress"          => "Karachi",
        "buyerRegistrationType" => "Unregistered",
        "invoiceRefNo"          => "",
        "scenarioId"            => strtoupper($scenario),
        "items" => [[
            "hsCode" => "0101.2100",
            "productDescription" => "Validation Element",
            "rate" => "18%",
            "uoM" => "Numbers, pieces, units",
            "quantity" => 1.00,
            "valueSalesExcludingST" => 100.00,
            "salesTaxApplicable" => 18.00,
            "totalValues" => 118.00,
            "fixedNotifiedValueOrRetailPrice" => 0.00,
            "salesTaxWithheldAtSource" => 0.00,
            "extraTax" => 0.00,
            "furtherTax" => 0.00,
            "sroScheduleNo" => "",
            "fedPayable" => 0.00,
            "discount" => 0.00,
            "saleType" => "Goods at standard rate (default)"
        ]]
    ];

    $response = Http::withToken($activeToken)->post($apiUrl, $payload);
    return $response->json();
});

// --- C. UTILITY / REFERENCE HANDLER ---
Route::get('/fbr/reference/provinces', function () use ($fbrConfig) {
    $currentEnv = $fbrConfig['env'];
    $response = Http::withToken($fbrConfig['tokens'][$currentEnv])->get($fbrConfig['endpoints']['provinces']);
    return $response->json();
});