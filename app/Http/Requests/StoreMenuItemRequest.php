<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menu_items,slug',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0.01|max:10000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2000',
            'is_featured' => 'nullable|boolean',
            'is_available' => 'nullable|boolean',
            'preparation_time' => 'nullable|integer|min:1|max:120',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Category is required.',
            'name.required' => 'Menu item name is required.',
            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a valid number.',
        ];
    }
}
