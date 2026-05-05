<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Table;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected CartService $cartService
    ) {}

    public function checkout()
    {
        $cart = $this->cartService->getCart();

        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Your cart is empty!');
        }

        $tables = Table::where('status', 'available')->get();
        $subtotal = $this->cartService->getSubtotal();
        $tax = $this->cartService->getTax();
        $total = $this->cartService->getTotal();

        return view('orders.checkout', compact('cart', 'tables', 'subtotal', 'tax', 'total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:dine_in,takeaway,delivery',
            'table_id' => 'nullable|required_if:type,dine_in|exists:tables,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'payment_method' => 'required|in:cash,card,online',
            'delivery_address' => 'nullable|required_if:type,delivery|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cart = $this->cartService->getCart();

        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Your cart is empty!');
        }

        try {
            $preparedOrder = $this->prepareCartOrder($cart);

            $order = DB::transaction(function () use ($validated, $preparedOrder) {
                $table = null;

                if ($validated['type'] === 'dine_in') {
                    $table = Table::query()
                        ->lockForUpdate()
                        ->find($validated['table_id']);

                    if (! $table || $table->status !== 'available') {
                        throw ValidationException::withMessages([
                            'table_id' => ['The selected table is no longer available.'],
                        ]);
                    }
                }

                $order = $this->orderService->createOrder([
                    'user_id' => auth()->id(),
                    'table_id' => $table?->id,
                    'type' => $validated['type'],
                    'status' => 'confirmed',
                    'payment_method' => $validated['payment_method'],
                    'subtotal' => $preparedOrder['subtotal'],
                    'tax' => $preparedOrder['tax'],
                    'total' => $preparedOrder['total'],
                    'notes' => $validated['notes'] ?? null,
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'delivery_address' => $validated['delivery_address'] ?? null,
                    'items' => $preparedOrder['items'],
                ]);

                if ($table) {
                    $table->update(['status' => 'occupied']);
                }

                return $order;
            });

            $this->cartService->clearCart();

            return redirect()->route('orders.confirmation', $order)
                ->with('success', 'Order placed successfully!');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'We could not place your order right now. Please review your cart and try again.');
        }
    }

    public function confirmation(Order $order)
    {
        $this->authorizeOrderAccess($order);
        $order->load(['items.menuItem', 'table']);

        return view('orders.confirmation', compact('order'));
    }

    public function track(Order $order)
    {
        $this->authorizeOrderAccess($order);
        $order->load(['items.menuItem', 'table']);

        return view('orders.track', compact('order'));
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['items.menuItem'])
            ->latest()
            ->paginate(10);

        return view('orders.my-orders', compact('orders'));
    }

    protected function authorizeOrderAccess(Order $order): void
    {
        $user = auth()->user();

        abort_unless($user && ($user->isStaff() || $order->user_id === $user->id), 403);
    }

    protected function prepareCartOrder(array $cart): array
    {
        $cartItems = Collection::make($cart)->values();
        $menuItemIds = $cartItems->pluck('menu_item_id')->filter()->unique()->all();
        $menuItems = MenuItem::query()
            ->publiclyVisible()
            ->whereIn('id', $menuItemIds)
            ->get()
            ->keyBy('id');

        if (count($menuItemIds) !== $menuItems->count()) {
            throw ValidationException::withMessages([
                'cart' => ['One or more items in your cart are no longer available.'],
            ]);
        }

        $preparedItems = [];
        $subtotal = 0.0;

        foreach ($cartItems as $item) {
            $menuItem = $menuItems->get($item['menu_item_id']);

            if (! $menuItem || ! $menuItem->is_available) {
                throw ValidationException::withMessages([
                    'cart' => ['One or more items in your cart are no longer available.'],
                ]);
            }

            $quantity = (int) ($item['quantity'] ?? 1);
            if ($quantity < 1 || $quantity > 20) {
                throw ValidationException::withMessages([
                    'cart' => ['Your cart contains an invalid quantity.'],
                ]);
            }

            $unitPrice = (float) $menuItem->price;
            $subtotal += $unitPrice * $quantity;

            $preparedItems[] = [
                'menu_item_id' => $menuItem->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'special_instructions' => $item['special_instructions'] ?? null,
            ];
        }

        $tax = round($subtotal * 0.10, 2);
        $total = round($subtotal + $tax, 2);

        return [
            'items' => $preparedItems,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
        ];
    }
}
