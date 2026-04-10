<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdSetting;
use Illuminate\Http\Request;

class AdController extends Controller
{
    public function index()
    {
        $settings = AdSetting::first() ?? new AdSetting();
        return view('admin.ads.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'ads_enabled' => 'boolean',
            'adsense_publisher_id' => 'nullable|string|max:50',
            'show_on_landing' => 'boolean',
            'show_on_dashboard' => 'boolean',
            'show_to_free_users_only' => 'boolean',
            'ad_slot_dashboard' => 'nullable|string|max:50',
            'ad_slot_landing' => 'nullable|string|max:50',
        ]);

        $settings = AdSetting::first();
        
        if ($settings) {
            $settings->update($validated);
        } else {
            AdSetting::create($validated);
        }

        return redirect()->back()->with('success', 'Ad settings updated successfully!');
    }
}
