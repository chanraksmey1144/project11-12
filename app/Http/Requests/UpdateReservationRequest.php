<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'nullable|in:pending,confirmed,completed,cancelled',
            'table_id' => 'nullable|exists:tables,id',
            'reservation_date' => 'nullable|date|after_or_equal:today',
            'reservation_time' => 'nullable|date_format:H:i',
            'guests' => 'nullable|integer|min:1|max:20',
            'special_requests' => 'nullable|string|max:1000',
        ];
    }
}
