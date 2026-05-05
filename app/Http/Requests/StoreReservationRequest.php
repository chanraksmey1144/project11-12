<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'table_id' => 'required|exists:tables,id',
            'customer_name' => 'required|string|max:25',
            'customer_email' => 'required|email|max:50',
            'customer_phone' => 'required|string|max:20',
            'guests' => 'required|integer|min:1|max:20',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required|date_format:H:i',
            'special_requests' => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'table_id.required' => 'Table selection is required.',
            'customer_name.required' => 'Customer name is required.',
            'customer_email.required' => 'Customer email is required.',
            'customer_phone.required' => 'Customer phone is required.',
            'guests.required' => 'Number of guests is required.',
            'reservation_date.required' => 'Reservation date is required.',
            'reservation_time.required' => 'Reservation time is required.',
        ];
    }
}
