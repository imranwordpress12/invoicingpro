<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $company = auth('company')->user();

        return view('company.profile.edit', compact('company'));
    }

    public function update(Request $request)
    {
        $company = auth('company')->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:companies,email,' . $company->id],
            'phone' => ['nullable', 'string'],
            'password' => ['nullable', 'min:8', 'confirmed'],
            'business_name' => ['nullable', 'string'],
            'business_type' => ['nullable', 'string'],
            'tax_number' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'state' => ['nullable', 'string'],
            'country' => ['nullable', 'string'],
            'postal_code' => ['nullable', 'string'],
            'website' => ['nullable', 'url'],
            'owner_name' => ['nullable', 'string'],
            'owner_email' => ['nullable', 'email'],
            'owner_phone' => ['nullable', 'string'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $company->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }
}
