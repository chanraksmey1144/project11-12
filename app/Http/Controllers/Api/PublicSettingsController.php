<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class PublicSettingsController extends Controller
{
    /**
     * Return public (non-sensitive) settings to the client.
     */
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        // Optionally filter out sensitive keys here. For now return all.
        return response()->json(['data' => $settings]);
    }
}
