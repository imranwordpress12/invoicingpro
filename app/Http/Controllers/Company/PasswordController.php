<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    public function edit()
    {
        $breadcrumbs = [['label' => 'User Settings'], ['label' => 'Change Password']];
        return view('company.settings.password', compact('breadcrumbs'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $company = auth('company')->user();

        if (!Hash::check($request->current_password, $company->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $company->update(['password' => $request->password]);

        return back()->with('success', 'Password updated successfully.');
    }
}
