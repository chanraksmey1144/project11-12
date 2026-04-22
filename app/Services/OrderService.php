<?php

namespace App\Services;

use App\Models\Order;

class OrderService
{
    public function createOrder(array $data): Order
    {
        $orderData = [
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $data['user_id'] ?? null,
            'table_id' => $data['table_id'] ?? null,
            'type' => $data['type'] ?? 'takeaway',
            'status' => $data['status'] ?? 'pending',
            'payment_status' => $data['payment_status'] ?? 'unpaid',
            'payment_method' => $data['payment_method'] ?? null,
            'subtotal' => $data['subtotal'] ?? 0,
            'tax' => $data['tax'] ?? 0,
            'discount' => $data['discount'] ?? 0,
            'delivery_fee' => $data['delivery_fee'] ?? 0,
            'total' => $data['total'] ?? 0,
            'notes' => $data['notes'] ?? null,
            'customer_name' => $data['customer_name'] ?? null,
            'customer_phone' => $data['customer_phone'] ?? null,
            'delivery_address' => $data['delivery_address'] ?? null,
        ];

        $order = Order::create($orderData);

        if (! empty($data['items']) && is_array($data['items'])) {
            foreach ($data['items'] as $item) {
                $order->items()->create([
                    'menu_item_id' => $item['menu_item_id'] ?? null,
                    'quantity' => $item['quantity'] ?? 1,
                    'unit_price' => $item['unit_price'] ?? 0,
                    'total_price' => ($item['quantity'] ?? 1) * ($item['unit_price'] ?? 0),
                    'special_instructions' => $item['special_instructions'] ?? null,
                ]);
            }
            $order->calculateTotals();
        }

        return $order;
    }

    public function updateStatus(Order $order, string $status): void
    {
        $order->update(['status' => $status]);

        if (! $order->table || ! in_array($status, ['served', 'delivered', 'cancelled'], true)) {
            return;
        }

        // Keep the table occupied while it still has other active orders.
        $hasActiveOrders = $order->table->orders()
            ->whereKeyNot($order->id)
            ->whereNotIn('status', ['served', 'delivered', 'cancelled'])
            ->exists();

        if (! $hasActiveOrders) {
            $order->table->update(['status' => 'available']);
        }
    }
}
