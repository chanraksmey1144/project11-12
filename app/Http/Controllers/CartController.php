<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService) {}

    public function index()
    {
        $cart = $this->cartService->getCart();
        $subtotal = $this->cartService->getSubtotal();
        $tax = $this->cartService->getTax();
        $total = $this->cartService->getTotal();

        return view('cart.index', compact('cart', 'subtotal', 'tax', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|integer|exists:menu_items,id',
            'quantity' => 'integer|min:1|max:20',
            'special_instructions' => 'nullable|string|max:500',
        ]);

        if (! MenuItem::query()->publiclyVisible()->whereKey($request->integer('menu_item_id'))->exists()) {
            throw ValidationException::withMessages([
                'menu_item_id' => ['The selected menu item is unavailable.'],
            ]);
        }

        $this->cartService->addItem(
            $request->menu_item_id,
            $request->quantity ?? 1,
            $request->special_instructions ?? ''
        );

        return back()->with('success', 'Item added to cart!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|integer',
            'quantity' => 'required|integer|min:0|max:20',
        ]);

        $this->cartService->updateQuantity($request->menu_item_id, $request->quantity);

        return back()->with('success', 'Cart updated!');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|integer',
        ]);

        $this->cartService->removeItem($request->menu_item_id);

        return back()->with('success', 'Item removed from cart!');
    }

    public function clear()
    {
        $this->cartService->clearCart();

        return back()->with('success', 'Cart cleared!');
    }

    // API endpoint for AJAX
    public function getCartData()
    {
        return response()->json([
            'cart' => $this->cartService->getCart(),
            'subtotal' => $this->cartService->getSubtotal(),
            'tax' => $this->cartService->getTax(),
            'total' => $this->cartService->getTotal(),
            'itemCount' => $this->cartService->getItemCount(),
        ]);
    }
}
