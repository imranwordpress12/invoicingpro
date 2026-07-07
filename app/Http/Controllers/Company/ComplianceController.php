<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;

class ComplianceController extends Controller
{
    public function index()
    {
        return view('company.compliance.index');
    }
}
