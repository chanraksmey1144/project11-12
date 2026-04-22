<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders' => Order::count(),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'today_revenue' => Order::whereDate('created_at', today())
                ->where('payment_status', 'paid')->sum('total'),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total'),
            'pending_orders' => Order::whereIn('status', ['pending', 'confirmed', 'preparing'])->count(),
            'total_customers' => User::whereNotIn('role', ['admin', 'staff', 'kitchen'])->count(),
            'total_menu_items' => MenuItem::count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
        ];

        $recentOrders = Order::with(['items.menuItem', 'table'])
            ->latest()
            ->take(10)
            ->get();

        $popularItems = MenuItem::withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->take(5)
            ->get();

        $dailyRevenue = Order::where('payment_status', 'paid')
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as revenue'))
            ->groupBy('date')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'popularItems', 'dailyRevenue'));
    }
}
