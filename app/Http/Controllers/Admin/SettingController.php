<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::first();
        return view(
            'settings.edit',
            compact('setting')
        );
    }
    public function update(Request $request)
    {
        $setting = Setting::first();
        if (!$setting) {
            $setting = new Setting();
        }
        $setting->site_name = $request->site_name;
        $setting->contact_email = $request->contact_email;
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo')
                ->store('settings', 'public');
            $setting->logo = $logo;
        }
        $setting->save();
        if ($request->filled('admin_email')) {
            $user = Auth::user();
            $user->email = $request->admin_email;
            if ($request->filled('password')) {
              $user->password = Hash::make(
                    $request->password
                );
            }
            $user->save();
        }
        return back()->with(
            'success',
            'Settings updated successfully.'
        );
    }
}