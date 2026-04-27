<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingsRequest;
use App\Models\Setting;
use App\Support\PublicMedia;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        $logoUrl = PublicMedia::url($settings['logo'] ?? null, 'images/placeholders/logo.svg');

        return view('admin.setting.index', compact('settings', 'logoUrl'));
    }

    public function update(UpdateSettingsRequest $request)
    {
        $data = $request->validated();

        // Handle file upload for logo separately (validated via UpdateSettingsRequest)
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $oldSetting = Setting::where('key', 'logo')->first();
            if ($oldSetting && $oldSetting->value) {
                Storage::disk('public')->delete($oldSetting->value);
            }

            $path = $file->store('settings', 'public');
            Setting::updateOrCreate(['key' => 'logo'], ['value' => $path]);
        }

        // Persist simple key => value settings
        $simpleKeys = [
            'site_name', 'site_tagline', 'phone', 'currency', 'address', 'max_party_size', 'interval',
        ];

        foreach ($simpleKeys as $key) {
            if (array_key_exists($key, $data)) {
                Setting::updateOrCreate(['key' => $key], ['value' => (string) $data[$key]]);
            }
        }

        $message = 'Configuration synchronized successfully!';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('success', $message);
    }
}
