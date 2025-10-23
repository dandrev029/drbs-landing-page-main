<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    /**
     * Display the settings page
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $settings = Setting::getAllGrouped();
        return view('admin.settings', compact('settings'));
    }

    /**
     * Update settings
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        // Get all settings to check their types
        $allSettings = Setting::all()->keyBy('key');
        
        // Process each setting
        foreach ($allSettings as $key => $setting) {
            if ($setting->type === 'boolean') {
                // For checkboxes, check if the key exists in the request
                $value = $request->has("settings.{$key}") ? '1' : '0';
            } else {
                // For other types, get the value from request or skip if not present
                $value = $request->input("settings.{$key}");
                if ($value === null) {
                    continue;
                }
            }
            
            $setting->value = $value;
            $setting->save();
            
            // Clear cache
            Cache::forget("setting_{$key}");
        }

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Settings updated successfully!');
    }
}
