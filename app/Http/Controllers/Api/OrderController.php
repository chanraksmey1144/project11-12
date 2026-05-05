<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Table;
use App\Services\ErrorLogService;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    /**
     * Get user's orders with filtering
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => 'nullable|in:pending,confirmed,preparing,ready,served,delivered,cancelled',
            'per_page' => 'nullable|integer|min:1|max:50',
        ]);

        try {
            $query = $request->user()
                ->orders()
                ->with(['items.menuItem.category', 'table'])
                ->latest();

            if (! empty($validated['status'])) {
                $query->where('status', $validated['status']);
            }

            return OrderResource::collection($query->paginate($validated['per_page'] ?? 10));
        } catch (Exception $e) {
            ErrorLogService::logOrderError(0, 'fetch_orders', $e);
            return response()->json([
                'message' => 'Failed to fetch orders',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred'
            ], 500);
        }
    }

    /**
     * Create a new order
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'type' => 'required|in:dine_in,takeaway,delivery',
                'table_id' => 'nullable|required_if:type,dine_in|exists:tables,id',
                'customer_name' => 'required|string|max:255',
                'customer_phone' => 'required|string|max:20',
                'payment_method' => 'required|in:cash,card,online',
                'delivery_address' => 'nullable|required_if:type,delivery|string|max:1000',
                'notes' => 'nullable|string|max:1000',
                'items' => 'required|array|min:1',
                'items.*.menu_item_id' => 'required|integer|exists:menu_items,id',
                'items.*.quantity' => 'required|integer|min:1|max:20',
                'items.*.special_instructions' => 'nullable|string|max:500',
            ]);

            $items = Collection::make($validated['items']);
            $menuItems = MenuItem::query()
                ->publiclyVisible()
                ->whereIn('id', $items->pluck('menu_item_id')->all())
                ->get()
                ->keyBy('id');

            $preparedItems = [];
            $subtotal = 0.0;

            foreach ($items as $item) {
                $menuItem = $menuItems->get($item['menu_item_id']);

                if (! $menuItem || ! $menuItem->is_available) {
                    ErrorLogService::logAvailabilityError(
                        $item['menu_item_id'],
                        'Unknown',
                        'Item unavailable or not found'
                    );
                    throw ValidationException::withMessages([
                        'items' => ['One or more selected menu items are unavailable.'],
                    ]);
                }

                $lineQuantity = (int) $item['quantity'];
                $unitPrice = (float) $menuItem->price;
                $subtotal += $unitPrice * $lineQuantity;

                $preparedItems[] = [
                    'menu_item_id' => $menuItem->id,
                    'quantity' => $lineQuantity,
                    'unit_price' => $unitPrice,
                    'special_instructions' => $item['special_instructions'] ?? null,
                ];
            }

            $tax = round($subtotal * 0.10, 2);
            $total = round($subtotal + $tax, 2);

            $order = DB::transaction(function () use ($request, $validated, $preparedItems, $subtotal, $tax, $total) {
                $table = null;
                $tableId = null;

                if (($validated['type'] ?? null) === 'dine_in') {
                    $table = Table::query()
                        ->lockForUpdate()
                        ->find($validated['table_id']);

                    if (! $table || $table->status !== 'available') {
                        ErrorLogService::logTableError(
                            $validated['table_id'] ?? 0,
                            'Table not available during order creation'
                        );
                        throw ValidationException::withMessages([
                            'table_id' => ['The selected table is no longer available.'],
                        ]);
                    }

                    $tableId = $table->id;
                }

                $order = $this->orderService->createOrder([
                    'user_id' => $request->user()->id,
                    'table_id' => $tableId,
                    'type' => $validated['type'],
                    'status' => 'confirmed',
                    'payment_method' => $validated['payment_method'],
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'total' => $total,
                    'notes' => $validated['notes'] ?? null,
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'delivery_address' => $validated['delivery_address'] ?? null,
                    'items' => $preparedItems,
                ]);

                if ($table) {
                    $table->update(['status' => 'occupied']);
                }

                ErrorLogService::logMetric('order_created', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'type' => $validated['type'],
                    'total' => $total,
                    'items_count' => count($preparedItems)
                ]);

                return $order->load(['items.menuItem.category', 'table']);
            });

            return response()->json([
                'message' => 'Order created successfully.',
                'data' => new OrderResource($order),
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            ErrorLogService::logOrderError(0, 'create_order', $e);
            return response()->json([
                'message' => 'Failed to create order',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred'
            ], 500);
        }
    }

    /**
     * Show order details
     */
    public function show(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Not found'], 404);
        }

        try {
            $order->load(['items.menuItem.category', 'table']);

            return response()->json([
                'data' => new OrderResource($order),
            ]);
        } catch (Exception $e) {
            ErrorLogService::logOrderError($order->id ?? 0, 'fetch_order', $e);
            return response()->json([
                'message' => 'Failed to fetch order',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred'
            ], 500);
        }
    }
}
