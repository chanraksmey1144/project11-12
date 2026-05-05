<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:tables,name',
            'capacity' => 'required|integer|min:1|max:20',
            'status' => 'nullable|in:available,occupied,reserved,maintenance',
            'qr_code' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Table name is required.',
            'capacity.required' => 'Table capacity is required.',
        ];
    }
}
