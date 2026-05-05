<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_item_to_cart(): void
    {
        $category = Category::create([
            'name' => 'Mains',
            'slug' => 'mains',
        ]);

        $menuItem = MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Pad Thai',
            'slug' => 'pad-thai',
            'price' => 12.50,
            'is_available' => true,
            'preparation_time' => 15,
        ]);

        $response = $this->post(route('cart.add'), [
            'menu_item_id' => $menuItem->id,
            'quantity' => 2,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertSame(2, session('cart')[$menuItem->id]['quantity']);
        $this->assertSame('Pad Thai', session('cart')[$menuItem->id]['name']);
    }

    public function test_authenticated_user_can_place_order_from_cart(): void
    {
        $user = User::factory()->create();
        $table = Table::create([
            'name' => 'T1',
            'capacity' => 4,
            'status' => 'available',
        ]);
        $category = Category::create([
            'name' => 'Desserts',
            'slug' => 'desserts',
        ]);
        $menuItem = MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Mango Sticky Rice',
            'slug' => 'mango-sticky-rice',
            'price' => 8.75,
            'is_available' => true,
            'preparation_time' => 10,
        ]);

        $this->withSession([
            'cart' => [
                $menuItem->id => [
                    'menu_item_id' => $menuItem->id,
                    'name' => $menuItem->name,
                    'unit_price' => 8.75,
                    'quantity' => 2,
                    'special_instructions' => 'No peanuts',
                ],
            ],
        ]);

        $response = $this->actingAs($user)->post(route('orders.store'), [
            'type' => 'dine_in',
            'table_id' => $table->id,
            'customer_name' => 'Test Customer',
            'customer_phone' => '0123456789',
            'payment_method' => 'cash',
        ]);

        $order = Order::with('items')->first();

        $response->assertRedirect(route('orders.confirmation', $order));
        $this->assertNotNull($order);
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame('dine_in', $order->type);
        $this->assertSame('confirmed', $order->status);
        $this->assertCount(1, $order->items);
        $this->assertSame('occupied', $table->fresh()->status);
        $this->assertEmpty(session('cart', []));

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.kitchen'))
            ->assertOk()
            ->assertSee($order->order_number);
    }
}
