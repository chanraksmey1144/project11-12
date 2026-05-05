<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'nullable|in:pending,confirmed,preparing,ready,served,delivered,cancelled',
            'payment_status' => 'nullable|in:unpaid,partial,paid',
            'payment_method' => 'nullable|in:cash,card,online',
            'notes' => 'nullable|string|max:1000',
        ];
    }
}
