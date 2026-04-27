<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Collection;

class SettingsService
{
    protected array $cache = [];

    public function get(string $key, mixed $default = null): mixed
    {
        if (isset($this->cache[$key])) {
            return $this->cache[$key];
        }

        $setting = Setting::where('key', $key)->first();
        $value = $setting ? $setting->value : $default;

        $this->cache[$key] = $value;

        return $value;
    }

    public function set(string $key, mixed $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        $this->cache[$key] = $value;
    }

    public function all(): array
    {
        return Setting::pluck('value', 'key')->toArray();
    }

    public function flush(): void
    {
        $this->cache = [];
    }

    public function currency(): string
    {
        return $this->get('currency', '$');
    }

    public function siteName(): string
    {
        return $this->get('site_name', 'Restaurant');
    }

    public function siteTagline(): ?string
    {
        return $this->get('site_tagline');
    }

    public function phone(): ?string
    {
        return $this->get('phone');
    }

    public function address(): ?string
    {
        return $this->get('address');
    }
}
