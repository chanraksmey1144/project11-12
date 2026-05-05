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
        $homeHeroImageUrl = PublicMedia::url(
            $settings['home_hero_image'] ?? null,
            'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=1200&h=1400&fit=crop'
        );

        return view('admin.setting.index', compact('settings', 'logoUrl', 'homeHeroImageUrl'));
    }

    public function update(UpdateSettingsRequest $request)
    {
        $data = $request->validated();

        $this->storeImageSetting($request, 'logo', 'logo');
        $this->storeImageSetting($request, 'home_hero_image', 'home_hero_image');

        // Persist simple key => value settings
        $simpleKeys = [
            'site_name', 'site_tagline', 'phone', 'currency', 'address', 'max_party_size', 'interval',
            'home_hero_eyebrow', 'home_hero_title', 'home_hero_highlight', 'home_hero_description',
            'home_special_label', 'home_special_title',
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

    protected function storeImageSetting(UpdateSettingsRequest $request, string $input, string $key): void
    {
        if (! $request->hasFile($input)) {
            return;
        }

        $oldSetting = Setting::where('key', $key)->first();
        if ($oldSetting && $oldSetting->value) {
            Storage::disk('public')->delete($oldSetting->value);
        }

        $path = $request->file($input)->store('settings', 'public');
        Setting::updateOrCreate(['key' => $key], ['value' => $path]);
    }
}
