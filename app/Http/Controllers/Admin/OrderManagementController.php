<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\OrderStatisticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class OrderManagementController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected OrderStatisticsService $statisticsService
    ) {}

    /**
     * List all orders with filters
     */
    public function index(Request $request)
    {
        $query = Order::with(['items.menuItem', 'table', 'user']);

        // Filters
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->type) {
            $query->where('type', $request->type);
        }
        if ($request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }
        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->min_total) {
            $query->where('total', '>=', $request->min_total);
        }
        if ($request->max_total) {
            $query->where('total', '<=', $request->max_total);
        }

        $orders = $query->latest()->paginate(20);

        if ($this->wantsJsonResponse($request)) {
            return OrderResource::collection($orders);
        }

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show order details
     */
    public function show(Request $request, Order $order)
    {
        $order->load(['items.menuItem', 'table', 'user']);

        if ($this->wantsJsonResponse($request)) {
            return response()->json([
                'data' => new OrderResource($order),
            ]);
        }

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,ready,served,delivered,cancelled',
        ]);
        
        $this->orderService->updateStatus($order, $request->status);

        if ($this->wantsJsonResponse($request) || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully',
                'data' => new OrderResource($order->fresh(['items.menuItem', 'table', 'user'])),
            ]);
        }

        return back()->with('success', 'Order status updated!');
    }

    /**
     * Update payment status
     */
    public function updatePayment(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:unpaid,partial,paid,refunded',
        ]);

        $order->update(['payment_status' => $request->payment_status]);

        if ($this->wantsJsonResponse($request)) {
            return response()->json([
                'success' => true,
                'message' => 'Payment status updated successfully',
                'data' => new OrderResource($order->fresh(['items.menuItem', 'table', 'user'])),
            ]);
        }

        return back()->with('success', 'Payment status updated!');
    }

    /**
     * Update order metadata from the admin API.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'sometimes|in:pending,confirmed,preparing,ready,served,delivered,cancelled',
            'payment_status' => 'sometimes|in:unpaid,partial,paid,refunded',
            'payment_method' => 'nullable|in:cash,card,online',
            'notes' => 'nullable|string|max:1000',
        ]);

        if (array_key_exists('status', $validated) && $validated['status'] !== $order->status) {
            $this->orderService->updateStatus($order, $validated['status']);
            unset($validated['status']);
        }

        if (! empty($validated)) {
            $order->update($validated);
        }

        return response()->json([
            'message' => 'Order updated successfully.',
            'data' => new OrderResource($order->fresh(['items.menuItem', 'table', 'user'])),
        ]);
    }

    /**
     * Kitchen display system view
     */
    public function kitchen()
    {
        $orders = $this->orderService->getPendingOrders();

        return view('admin.orders.kitchen', compact('orders'));
    }

    /**
     * Dashboard with statistics
     */
    public function dashboard()
    {
        $stats = $this->statisticsService->getPerformanceMetrics();
        $kitchenStats = $this->statisticsService->getKitchenStats();
        $dailyRevenue = $this->statisticsService->getDailyRevenueTrend(7);
        $bestSellers = $this->statisticsService->getBestSellingItems(5);
        $orderTypes = $this->statisticsService->getOrderTypeBreakdown();
        $customerInsights = $this->statisticsService->getCustomerInsights();

        return view('admin.orders.dashboard', compact(
            'stats',
            'kitchenStats',
            'dailyRevenue',
            'bestSellers',
            'orderTypes',
            'customerInsights'
        ));
    }

    /**
     * Export orders to CSV
     */
    public function export(Request $request)
    {
        $orders = $this->orderService->getFilteredOrders([
            'status' => $request->status,
            'type' => $request->type,
            'date' => $request->date,
            'payment_status' => $request->payment_status,
        ]);

        $filename = 'orders_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv;charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $columns = ['Order Number', 'Type', 'Status', 'Payment Status', 'Total', 'Customer', 'Phone', 'Table', 'Created At'];

        $callback = function() use ($orders, $columns) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, $columns);
            
            // Data
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    ucfirst(str_replace('_', ' ', $order->type)),
                    ucfirst($order->status),
                    ucfirst($order->payment_status),
                    $order->total,
                    $order->customer_name,
                    $order->customer_phone,
                    $order->table?->name ?? 'N/A',
                    $order->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Get quick stats
     */
    public function stats()
    {
        return response()->json([
            'performance' => $this->statisticsService->getPerformanceMetrics(),
            'kitchen' => $this->statisticsService->getKitchenStats(),
        ]);
    }

    protected function wantsJsonResponse(Request $request): bool
    {
        return $request->expectsJson() || $request->is('api/*');
    }
}
