<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Services\SalesInvoiceStatsService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(protected SalesInvoiceStatsService $statsService) {}

    public function index(Request $request)
    {
        $company = auth('company')->user();
        $stats = $this->statsService->dashboardStats(
            $company,
            $request->input('date_from'),
            $request->input('date_to')
        );

        return view('company.dashboard', compact('stats'));
    }
}
