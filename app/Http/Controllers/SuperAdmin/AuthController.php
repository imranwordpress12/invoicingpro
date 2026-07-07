<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (auth('super_admin')->check()) {
            return redirect()->route('super-admin.dashboard');
        }

        return view('auth.super-admin-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (auth('super_admin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (!auth('super_admin')->user()->is_active) {
                auth('super_admin')->logout();
                return back()->with('error', 'Your account has been deactivated.');
            }

            return redirect()->intended(route('super-admin.dashboard'));
        }

        return back()->with('error', 'Invalid credentials.')->onlyInput('email');
    }

    public function logout(Request $request)
    {
        auth('super_admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('super-admin.login');
    }
}
