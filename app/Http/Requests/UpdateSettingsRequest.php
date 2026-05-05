<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Already protected by 'staff' middleware; allow here.
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|dimensions:max_width=2000,max_height=2000|max:2048',
            'home_hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|dimensions:max_width=4000,max_height=4000|max:4096',
            'site_name' => 'nullable|string|max:50',
            'site_tagline' => 'nullable|string|max:255',
            'home_hero_eyebrow' => 'nullable|string|max:255',
            'home_hero_title' => 'nullable|string|max:255',
            'home_hero_highlight' => 'nullable|string|max:255',
            'home_hero_description' => 'nullable|string|max:1000',
            'home_special_label' => 'nullable|string|max:255',
            'home_special_title' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'currency' => 'nullable|string|max:3',
            'address' => 'nullable|string|max:1000',
            'max_party_size' => 'nullable|integer|min:1|max:100',
            'interval' => 'nullable|integer|min:1|max:1440',
        ];
    }

    public function messages(): array
    {
        return [
            'logo.image' => 'Logo must be a valid image.',
            'logo.max' => 'Logo must be under 2MB.',
            'home_hero_image.image' => 'Home hero image must be a valid image.',
            'home_hero_image.max' => 'Home hero image must be under 4MB.',
        ];
    }
}
