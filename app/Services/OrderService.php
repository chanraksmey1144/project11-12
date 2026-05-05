<?php

namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class OrderService
{
    /**
     * Create a new order with items
     */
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

    /**
     * Update order status and handle table availability
     */
    public function updateStatus(Order $order, string $status): void
    {
        $order->update(['status' => $status]);

        // Handle table status changes
        if (! $order->table || ! in_array($status, ['served', 'delivered', 'cancelled'], true)) {
            return;
        }

        // Check if table still has active orders
        $hasActiveOrders = $order->table->orders()
            ->whereKeyNot($order->id)
            ->whereNotIn('status', ['served', 'delivered', 'cancelled'])
            ->exists();

        if (! $hasActiveOrders) {
            $order->table->update(['status' => 'available']);
        }
    }

    /**
     * Get all pending orders with relations
     */
    public function getPendingOrders(): Collection
    {
        return Order::whereIn('status', ['confirmed', 'preparing'])
            ->with(['items.menuItem', 'table', 'user'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Get overdue orders (taking longer than expected)
     */
    public function getOverdueOrders(int $minutes = 30): Collection
    {
        return Order::whereIn('status', ['confirmed', 'preparing'])
            ->where('created_at', '<', Carbon::now()->subMinutes($minutes))
            ->with(['items.menuItem', 'table', 'user'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Calculate average preparation time
     */
    public function getAveragePreparationTime(): int
    {
        $orders = Order::whereIn('status', ['ready', 'served', 'delivered'])
            ->whereBetween('created_at', [Carbon::now()->subDay(), Carbon::now()])
            ->get(['created_at', 'updated_at']);

        $avgSeconds = $orders->avg(function (Order $order) {
            if (! $order->created_at || ! $order->updated_at) {
                return 0;
            }

            return $order->created_at->diffInSeconds($order->updated_at);
        }) ?? 0;

        return (int) ceil($avgSeconds / 60);
    }

    /**
     * Get order statistics for dashboard
     */
    public function getOrderStatistics(): array
    {
        $today = Carbon::now()->startOfDay();
        $now = Carbon::now();

        $totalOrders = Order::whereDate('created_at', $today)->count();
        $completedOrders = Order::whereDate('created_at', $today)
            ->whereIn('status', ['served', 'delivered'])
            ->count();
        $pendingOrders = Order::whereIn('status', ['confirmed', 'preparing'])->count();
        $totalRevenue = Order::whereDate('created_at', $today)
            ->whereIn('status', ['served', 'delivered'])
            ->sum('total');

        $avgPrepTime = $this->getAveragePreparationTime();

        return [
            'total_orders' => $totalOrders,
            'completed_orders' => $completedOrders,
            'pending_orders' => $pendingOrders,
            'completion_rate' => $totalOrders > 0 ? round(($completedOrders / $totalOrders) * 100, 2) : 0,
            'total_revenue' => $totalRevenue,
            'average_prep_time' => $avgPrepTime,
            'timestamp' => $now
        ];
    }

    /**
     * Get orders by status
     */
    public function getOrdersByStatus(string $status, int $limit = 50): Collection
    {
        return Order::where('status', $status)
            ->with(['items.menuItem', 'table', 'user'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get orders by type (dine_in, takeaway, delivery)
     */
    public function getOrdersByType(string $type, int $limit = 50): Collection
    {
        return Order::where('type', $type)
            ->with(['items.menuItem', 'table', 'user'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get revenue statistics
     */
    public function getRevenueStatistics(Carbon $startDate = null, Carbon $endDate = null): array
    {
        $startDate = $startDate ?? Carbon::now()->subDays(7)->startOfDay();
        $endDate = $endDate ?? Carbon::now()->endOfDay();

        $revenue = Order::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', ['served', 'delivered'])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as order_count, SUM(total) as total_revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return $revenue->toArray();
    }

    /**
     * Get average order value
     */
    public function getAverageOrderValue(Carbon $startDate = null): float
    {
        $startDate = $startDate ?? Carbon::now()->subDay()->startOfDay();

        return (float) Order::where('created_at', '>=', $startDate)
            ->whereIn('status', ['served', 'delivered'])
            ->avg('total') ?? 0;
    }

    /**
     * Bulk update order status
     */
    public function bulkUpdateStatus(array $orderIds, string $status): int
    {
        return Order::whereIn('id', $orderIds)->update(['status' => $status]);
    }

    /**
     * Get orders with optional filters
     */
    public function getFilteredOrders(array $filters): Collection
    {
        $query = Order::with(['items.menuItem', 'table', 'user']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['date'])) {
            $query->whereDate('created_at', $filters['date']);
        }

        if (isset($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (isset($filters['min_total'])) {
            $query->where('total', '>=', $filters['min_total']);
        }

        if (isset($filters['max_total'])) {
            $query->where('total', '<=', $filters['max_total']);
        }

        return $query->latest()->get();
    }
}
