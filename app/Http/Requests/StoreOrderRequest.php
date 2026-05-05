<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:dine_in,takeaway,delivery',
            'table_id' => 'nullable|required_if:type,dine_in|exists:tables,id',
            'customer_name' => 'required|string|max:25',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:50',
            'payment_method' => 'required|in:cash,card,online',
            'delivery_address' => 'nullable|required_if:type,delivery|string|max:1000',
            'delivery_fee' => 'nullable|numeric|min:0|max:50',
            'discount' => 'nullable|numeric|min:0|max:1000',
            'notes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|integer|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1|max:100',
            'items.*.special_instructions' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Order type is required.',
            'table_id.required_if' => 'Table is required for dine-in orders.',
            'customer_name.required' => 'Customer name is required.',
            'customer_phone.required' => 'Customer phone is required.',
            'payment_method.required' => 'Payment method is required.',
            'delivery_address.required_if' => 'Delivery address is required for delivery orders.',
            'items.required' => 'At least one menu item is required.',
            'items.*.menu_item_id.required' => 'Menu item ID is required for each item.',
            'items.*.quantity.required' => 'Quantity is required for each item.',
        ];
    }
}
