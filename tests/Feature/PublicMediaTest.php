<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicMediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_route_serves_existing_public_disk_file(): void
    {
        Storage::disk('public')->put('tests/sample.txt', 'media-ok');

        $this->get(route('media.public', ['path' => 'tests/sample.txt']))
            ->assertOk();
    }

    public function test_menu_item_image_url_falls_back_to_placeholder_when_image_is_missing(): void
    {
        $menuItem = new MenuItem([
            'name' => 'Placeholder Dish',
        ]);

        $this->assertStringContainsString('/images/placeholders/menu-item.svg', $menuItem->image_url);
    }

    public function test_order_item_exposes_product_image_url(): void
    {
        Storage::disk('public')->put('tests/item.jpg', 'x');

        $category = Category::create([
            'name' => 'Test',
            'slug' => 'test',
            'is_active' => true,
        ]);

        $menuItem = MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Dish',
            'slug' => 'dish',
            'price' => 10,
            'image' => 'tests/item.jpg',
            'is_available' => true,
            'preparation_time' => 10,
        ]);

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'type' => 'takeaway',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'subtotal' => 10,
            'tax' => 1,
            'total' => 11,
            'customer_name' => 'Guest',
            'customer_phone' => '0000000000',
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $menuItem->id,
            'quantity' => 1,
            'unit_price' => 10,
            'total_price' => 10,
        ]);

        $this->assertNotEmpty($orderItem->product_image_url);
    }
}
