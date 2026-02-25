<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.pages.settings.general-setting');
    }

    public function update(SettingRequest $request)
    {
        $validated = $request->validated();

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        Cache::forget('settings');
        return redirect()->back()->with('success', 'Settings updated successfully.');

    }

    public function instructorCommission()
    {
        return view('admin.pages.settings.commission-setting');
    }

    public function updateInstructorCommission(Request $request)
    {
        $validated = $request->validate([
            'instructor_commission' => 'required|numeric',
        ]);

        Setting::updateOrCreate(
            ['key' => 'instructor_commission'],
            ['value' => $validated['instructor_commission']]
        );
        Cache::forget('settings');
        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
