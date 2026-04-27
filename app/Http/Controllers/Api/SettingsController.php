<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return response()->json(['data' => $settings]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        if (! $user || ! method_exists($user, 'isStaff') || ! $user->isStaff()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->all();
        unset($data['_token']);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => is_array($value) ? json_encode($value) : (string) $value]);
        }

        return response()->json(['message' => 'Settings updated']);
    }
}
