<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class PublicMediaController extends Controller
{
    public function show(string $path)
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        abort_if(str_contains($normalized, '..'), 404);
        abort_unless(Storage::disk('public')->exists($normalized), 404);

        return Storage::disk('public')->response($normalized);
    }
}

