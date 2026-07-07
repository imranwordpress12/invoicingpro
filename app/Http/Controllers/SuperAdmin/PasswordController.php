<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    public function edit()
    {
        $breadcrumbs = [['label' => 'Settings'], ['label' => 'Change Password']];

        return view('super-admin.settings.password', compact('breadcrumbs'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $superAdmin = auth('super_admin')->user();

        if (!Hash::check($request->current_password, $superAdmin->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $superAdmin->update(['password' => $request->password]);

        return back()->with('success', 'Password updated successfully.');
    }
}
