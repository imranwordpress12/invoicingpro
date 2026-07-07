<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class NotificationSettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'expiry_email_days_before' => Setting::get('expiry_email_days_before', 3),
            'expiry_email_on_expiry' => Setting::get('expiry_email_on_expiry', true),
            'expiry_email_days_after' => Setting::get('expiry_email_days_after', 1),
        ];

        $breadcrumbs = [['label' => 'Notifications']];

        return view('super-admin.notifications.index', compact('settings', 'breadcrumbs'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'expiry_email_days_before' => ['required', 'integer', 'min:1', 'max:30'],
            'expiry_email_on_expiry' => ['boolean'],
            'expiry_email_days_after' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        Setting::set('expiry_email_days_before', $data['expiry_email_days_before']);
        Setting::set('expiry_email_on_expiry', $request->boolean('expiry_email_on_expiry'));
        Setting::set('expiry_email_days_after', $data['expiry_email_days_after']);

        return back()->with('success', 'Notification settings saved.');
    }
}
