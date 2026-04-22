<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicMedia
{
    public static function url(?string $path, ?string $fallback = null): ?string
    {
        if (! is_string($path) || trim($path) === '') {
            return self::fallbackUrl($fallback);
        }

        $candidate = trim($path);

        if (Str::startsWith($candidate, ['http://', 'https://', 'data:'])) {
            return $candidate;
        }

        $candidate = ltrim(str_replace('\\', '/', $candidate), '/');

        if (Str::startsWith($candidate, 'storage/')) {
            $candidate = Str::after($candidate, 'storage/');
        }

        if (! Storage::disk('public')->exists($candidate)) {
            return self::fallbackUrl($fallback);
        }

        return self::publicStorageIsLinked()
            ? asset('storage/'.$candidate)
            : route('media.public', ['path' => $candidate]);
    }

    protected static function fallbackUrl(?string $fallback): ?string
    {
        if (! is_string($fallback) || trim($fallback) === '') {
            return null;
        }

        $fallback = trim($fallback);

        if (Str::startsWith($fallback, ['http://', 'https://', 'data:'])) {
            return $fallback;
        }

        return asset(ltrim($fallback, '/'));
    }

    protected static function publicStorageIsLinked(): bool
    {
        $storagePath = public_path('storage');

        return is_link($storagePath) || is_dir($storagePath);
    }
}

