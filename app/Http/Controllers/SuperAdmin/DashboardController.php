<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'companies' => Company::count(),
            'active_companies' => Company::where('status', 'active')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'paid_payments' => Payment::where('status', 'paid')->count(),
            'refunded_payments' => Payment::where('status', 'refunded')->count(),
        ];

        $recentCompanies = Company::latest()->take(5)->get();
        $recentPayments = Payment::with('company')->latest()->take(5)->get();

        return view('super-admin.dashboard', compact('stats', 'recentCompanies', 'recentPayments'));
    }
}
