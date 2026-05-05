<?php

namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class OrderStatisticsService
{
    /**
     * Get comprehensive kitchen statistics
     */
    public function getKitchenStats(): array
    {
        $confirmedCount = Order::where('status', 'confirmed')->count();
        $preparingCount = Order::where('status', 'preparing')->count();
        $readyCount = Order::where('status', 'ready')->count();

        $avgPrepTime = $this->getAveragePreparationTimeMinutes();
        $oldestOrderAge = $this->getOldestOrderAgeMinutes();

        return [
            'confirmed' => $confirmedCount,
            'preparing' => $preparingCount,
            'ready' => $readyCount,
            'total_active' => $confirmedCount + $preparingCount,
            'avg_prep_time' => $avgPrepTime,
            'oldest_order_age' => $oldestOrderAge,
            'timestamp' => now()
        ];
    }

    /**
     * Get hourly order statistics
     */
    public function getHourlyStats(int $hoursBack = 24): array
    {
        $stats = [];
        $now = Carbon::now();

        for ($i = $hoursBack; $i >= 0; $i--) {
            $hour = $now->copy()->subHours($i)->startOfHour();
            $nextHour = $hour->copy()->addHour();

            $count = Order::whereBetween('created_at', [$hour, $nextHour])
                ->whereIn('status', ['served', 'delivered'])
                ->count();

            $revenue = Order::whereBetween('created_at', [$hour, $nextHour])
                ->whereIn('status', ['served', 'delivered'])
                ->sum('total');

            $stats[] = [
                'hour' => $hour->format('H:00'),
                'orders' => $count,
                'revenue' => round($revenue, 2)
            ];
        }

        return $stats;
    }

    /**
     * Get daily revenue trend
     */
    public function getDailyRevenueTrend(int $daysBack = 7): array
    {
        $trend = [];
        
        for ($i = $daysBack; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->startOfDay();
            $nextDate = $date->copy()->addDay();

            $revenue = Order::whereBetween('created_at', [$date, $nextDate])
                ->whereIn('status', ['served', 'delivered'])
                ->sum('total');

            $orders = Order::whereBetween('created_at', [$date, $nextDate])
                ->whereIn('status', ['served', 'delivered'])
                ->count();

            $trend[] = [
                'date' => $date->format('Y-m-d'),
                'day' => $date->format('l'),
                'revenue' => round($revenue, 2),
                'orders' => $orders
            ];
        }

        return $trend;
    }

    /**
     * Get order type breakdown
     */
    public function getOrderTypeBreakdown(): array
    {
        $today = Carbon::now()->startOfDay();

        $typeBreakdown = Order::whereDate('created_at', $today)
            ->whereIn('status', ['served', 'delivered'])
            ->selectRaw('type, COUNT(*) as count, SUM(total) as revenue')
            ->groupBy('type')
            ->pluck('count', 'type');

        return [
            'dine_in' => $typeBreakdown->get('dine_in', 0),
            'takeaway' => $typeBreakdown->get('takeaway', 0),
            'delivery' => $typeBreakdown->get('delivery', 0)
        ];
    }

    /**
     * Get payment method breakdown
     */
    public function getPaymentMethodBreakdown(): array
    {
        $today = Carbon::now()->startOfDay();

        return Order::whereDate('created_at', $today)
            ->whereIn('status', ['served', 'delivered'])
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total) as revenue')
            ->groupBy('payment_method')
            ->get()
            ->mapWithKeys(fn($item) => [
                $item->payment_method => [
                    'count' => $item->count,
                    'revenue' => round($item->revenue, 2)
                ]
            ])
            ->toArray();
    }

    /**
     * Get best selling items
     */
    public function getBestSellingItems(int $limit = 10): Collection
    {
        return \DB::table('order_items')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'served')
            ->orWhere('orders.status', 'delivered')
            ->selectRaw('menu_items.name, SUM(order_items.quantity) as total_sold, SUM(order_items.total_price) as total_revenue')
            ->groupBy('menu_items.id', 'menu_items.name')
            ->orderByDesc('total_sold')
            ->limit($limit)
            ->get();
    }

    /**
     * Get customer insights
     */
    public function getCustomerInsights(): array
    {
        $today = Carbon::now()->startOfDay();

        $totalCustomers = Order::whereDate('created_at', $today)
            ->distinct('customer_name')
            ->count();

        $repeatCustomers = \DB::table('orders')
            ->selectRaw('customer_phone, COUNT(*) as order_count')
            ->where('customer_phone', '!=', null)
            ->where('customer_phone', '!=', '')
            ->whereDate('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('customer_phone')
            ->having('order_count', '>', 1)
            ->count();

        $avgOrderValue = Order::whereDate('created_at', $today)
            ->whereIn('status', ['served', 'delivered'])
            ->avg('total') ?? 0;

        return [
            'total_customers' => $totalCustomers,
            'repeat_customers' => $repeatCustomers,
            'avg_order_value' => round($avgOrderValue, 2)
        ];
    }

    /**
     * Get performance metrics
     */
    public function getPerformanceMetrics(): array
    {
        $today = Carbon::now()->startOfDay();
        $todayOrders = Order::whereDate('created_at', $today)->count();
        $completedOrders = Order::whereDate('created_at', $today)
            ->whereIn('status', ['served', 'delivered'])
            ->count();

        $cancellations = Order::whereDate('created_at', $today)
            ->where('status', 'cancelled')
            ->count();

        $avgPrepTime = $this->getAveragePreparationTimeMinutes();

        return [
            'total_orders_today' => $todayOrders,
            'completed_orders' => $completedOrders,
            'completion_rate' => $todayOrders > 0 ? round(($completedOrders / $todayOrders) * 100, 2) : 0,
            'cancellation_rate' => $todayOrders > 0 ? round(($cancellations / $todayOrders) * 100, 2) : 0,
            'avg_prep_time_minutes' => $avgPrepTime,
            'total_revenue_today' => round(
                Order::whereDate('created_at', $today)
                    ->whereIn('status', ['served', 'delivered'])
                    ->sum('total'),
                2
            )
        ];
    }

    /**
     * Get average preparation time in minutes
     */
    private function getAveragePreparationTimeMinutes(): int
    {
        $orders = Order::whereIn('status', ['ready', 'served', 'delivered'])
            ->whereDate('created_at', Carbon::now())
            ->whereBetween('updated_at', [
                Carbon::now()->startOfDay(),
                Carbon::now()->endOfDay()
            ])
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
     * Get oldest order age in minutes
     */
    private function getOldestOrderAgeMinutes(): int
    {
        $oldest = Order::whereIn('status', ['confirmed', 'preparing'])
            ->oldest()
            ->first();

        if (!$oldest) {
            return 0;
        }

        return (int) $oldest->created_at->diffInMinutes(now());
    }
}
