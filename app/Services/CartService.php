<?php

namespace App\Services;

use App\Models\MenuItem;
use Illuminate\Support\Collection;

class CartService
{
    public function getCart(): array
    {
        return session('cart', []);
    }

    public function getSubtotal(): float
    {
        $cart = $this->getCart();
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += ($item['unit_price'] ?? 0) * ($item['quantity'] ?? 1);
        }

        return (float) $subtotal;
    }

    public function getTax(): float
    {
        return round($this->getSubtotal() * 0.10, 2);
    }

    public function getTotal(): float
    {
        return round($this->getSubtotal() + $this->getTax(), 2);
    }

    public function getItemCount(): int
    {
        $cart = $this->getCart();
        $count = 0;

        foreach ($cart as $item) {
            $count += (int) ($item['quantity'] ?? 1);
        }

        return $count;
    }

    public function addItem(int $menuItemId, int $quantity = 1, string $specialInstructions = ''): void
    {
        $menuItem = MenuItem::query()
            ->publiclyVisible()
            ->findOrFail($menuItemId);
        $cart = $this->getCart();
        $quantity = min(20, max(1, $quantity));

        if (isset($cart[$menuItemId])) {
            $cart[$menuItemId]['name'] = $menuItem->name;
            $cart[$menuItemId]['image'] = $menuItem->image_url;
            $cart[$menuItemId]['unit_price'] = (float) $menuItem->price;
            $cart[$menuItemId]['quantity'] = min(20, $cart[$menuItemId]['quantity'] + $quantity);
            $cart[$menuItemId]['special_instructions'] = $specialInstructions ?: ($cart[$menuItemId]['special_instructions'] ?? '');
        } else {
            $cart[$menuItemId] = [
                'menu_item_id' => $menuItem->id,
                'name' => $menuItem->name,
                'image' => $menuItem->image_url,
                'unit_price' => (float) $menuItem->price,
                'quantity' => $quantity,
                'special_instructions' => $specialInstructions,
            ];
        }

        session(['cart' => $cart]);
    }

    public function updateQuantity(int $menuItemId, int $quantity): void
    {
        $cart = $this->getCart();

        if (! isset($cart[$menuItemId])) {
            return;
        }

        if ($quantity <= 0) {
            $this->removeItem($menuItemId);

            return;
        }

        $cart[$menuItemId]['quantity'] = $quantity;
        $cart[$menuItemId]['quantity'] = min(20, max(1, $cart[$menuItemId]['quantity']));

        session(['cart' => $cart]);
    }

    public function removeItem(int $menuItemId): void
    {
        $cart = $this->getCart();
        unset($cart[$menuItemId]);

        session(['cart' => $cart]);
    }

    public function clearCart(): void
    {
        session()->forget('cart');
    }

    public function getOrderItemsPayload(): array
    {
        return Collection::make($this->getCart())
            ->map(fn (array $item) => [
                'menu_item_id' => $item['menu_item_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'special_instructions' => $item['special_instructions'] ?? null,
            ])
            ->values()
            ->all();
    }
}
