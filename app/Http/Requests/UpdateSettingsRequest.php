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
            'site_name' => 'nullable|string|max:255',
            'site_tagline' => 'nullable|string|max:255',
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
        ];
    }
}
