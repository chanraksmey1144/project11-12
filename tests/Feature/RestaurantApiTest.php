<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RestaurantApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_fetch_profile_via_api(): void
    {
        $registerResponse = $this->postJson('/api/v1/auth/register', [
            'name' => 'API User',
            'email' => 'api@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '0123456789',
            'address' => 'Bangkok',
        ]);

        $registerResponse
            ->assertCreated()
            ->assertJsonPath('user.email', 'api@example.com')
            ->assertJsonStructure([
                'message',
                'token',
                'user' => ['id', 'name', 'email', 'phone', 'address', 'role'],
            ]);

        $token = $registerResponse->json('token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/user')
            ->assertOk()
            ->assertJsonPath('user.phone', '0123456789');
    }

    public function test_public_catalog_endpoints_return_restaurant_data(): void
    {
        $category = Category::create([
            'name' => 'Mains',
            'slug' => 'mains',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Pad Kra Pao',
            'slug' => 'pad-kra-pao',
            'description' => 'Thai basil stir fry',
            'price' => 9.95,
            'is_featured' => true,
            'is_available' => true,
            'preparation_time' => 12,
        ]);

        Table::create([
            'name' => 'A1',
            'capacity' => 4,
            'status' => 'available',
        ]);

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'mains');

        $this->getJson('/api/v1/menu-items?featured=1')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'pad-kra-pao');

        $this->getJson('/api/v1/tables')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'A1');
    }

    public function test_authenticated_user_can_place_and_list_orders_via_api(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Desserts',
            'slug' => 'desserts',
            'is_active' => true,
        ]);
        $table = Table::create([
            'name' => 'T2',
            'capacity' => 2,
            'status' => 'available',
        ]);
        $menuItem = MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Mango Sticky Rice',
            'slug' => 'mango-sticky-rice',
            'price' => 8.75,
            'is_available' => true,
            'preparation_time' => 10,
        ]);

        Sanctum::actingAs($user);

        $createResponse = $this->postJson('/api/v1/orders', [
            'type' => 'dine_in',
            'table_id' => $table->id,
            'customer_name' => 'API Customer',
            'customer_phone' => '0999999999',
            'payment_method' => 'cash',
            'items' => [
                [
                    'menu_item_id' => $menuItem->id,
                    'quantity' => 2,
                    'special_instructions' => 'Less sugar',
                ],
            ],
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('data.type', 'dine_in')
            ->assertJsonPath('data.status', 'confirmed')
            ->assertJsonPath('data.items.0.menu_item.slug', 'mango-sticky-rice');

        $this->assertSame('occupied', $table->fresh()->status);

        $this->getJson('/api/v1/orders')
            ->assertOk()
            ->assertJsonPath('data.0.customer_name', 'API Customer');
    }

    public function test_user_cannot_fetch_another_users_order_via_api(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $owner->id,
            'type' => 'takeaway',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'subtotal' => 10,
            'tax' => 1,
            'total' => 11,
            'customer_name' => 'Private Customer',
            'customer_phone' => '1234567890',
        ]);

        Sanctum::actingAs($otherUser);

        $this->getJson("/api/v1/orders/{$order->id}")
            ->assertNotFound()
            ->assertJsonPath('message', 'Not found');
    }

    public function test_guest_can_create_reservation_via_api(): void
    {
        $table = Table::create([
            'name' => 'R1',
            'capacity' => 6,
            'status' => 'available',
        ]);

        $this->postJson('/api/v1/reservations', [
            'table_id' => $table->id,
            'customer_name' => 'Guest Booker',
            'customer_email' => 'guest@example.com',
            'customer_phone' => '0888888888',
            'guests' => 4,
            'reservation_date' => now()->addDay()->toDateString(),
            'reservation_time' => '18:30',
            'special_requests' => 'Window seat',
        ])
            ->assertCreated()
            ->assertJsonPath('data.customer_name', 'Guest Booker')
            ->assertJsonPath('data.reservation_time', '18:30')
            ->assertJsonPath('data.table.name', 'R1');
    }
}
