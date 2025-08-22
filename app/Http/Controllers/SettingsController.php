<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function index()
    {
        $notificationSettings = Setting::getByGroup('notifications');
        $generalSettings = Setting::getByGroup('general');
        
        return view('settings.index', compact('notificationSettings', 'generalSettings'))
            ->withErrors([]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'low_stock_notification_email' => 'required|email',
            'low_stock_threshold' => 'required|integer|min:1',
            'low_stock_notifications_enabled' => 'boolean',
            'low_stock_notification_frequency' => 'required|in:daily,weekly',
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email',
            'company_phone' => 'required|string|max:20',
            'company_address' => 'required|string|max:500',
        ]);

        // Update notification settings
        Setting::set('low_stock_notification_email', $request->low_stock_notification_email, 'string', 'notifications');
        Setting::set('low_stock_threshold', $request->low_stock_threshold, 'integer', 'notifications');
        Setting::set('low_stock_notifications_enabled', $request->has('low_stock_notifications_enabled'), 'boolean', 'notifications');
        Setting::set('low_stock_notification_frequency', $request->low_stock_notification_frequency, 'string', 'notifications');

        // Update general settings
        Setting::set('company_name', $request->company_name, 'string', 'general');
        Setting::set('company_email', $request->company_email, 'string', 'general');
        Setting::set('company_phone', $request->company_phone, 'string', 'general');
        Setting::set('company_address', $request->company_address, 'string', 'general');

        return redirect()->route('settings.index')->with('success', 'Settings updated successfully!');
    }
}
