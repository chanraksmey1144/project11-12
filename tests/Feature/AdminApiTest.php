<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_access_admin_api_routes(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer, 'sanctum')
            ->getJson('/api/v1/admin/categories')
            ->assertForbidden();
    }

    public function test_admin_api_routes_return_json_for_management_views(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $category = Category::create([
            'name' => 'Entrees',
            'slug' => 'entrees',
            'is_active' => true,
        ]);

        $menuItem = MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Rice Bowl',
            'slug' => 'rice-bowl',
            'price' => 8.50,
            'is_available' => true,
            'is_featured' => false,
            'preparation_time' => 10,
        ]);

        $table = Table::create([
            'name' => 'Table 1',
            'capacity' => 4,
            'status' => 'available',
        ]);

        Order::create([
            'order_number' => Order::generateOrderNumber(),
            'table_id' => $table->id,
            'type' => 'dine_in',
            'status' => 'confirmed',
            'payment_status' => 'unpaid',
            'subtotal' => 8.50,
            'tax' => 0.85,
            'total' => 9.35,
            'customer_name' => 'Admin Test',
            'customer_phone' => '1234567890',
        ]);

        Reservation::create([
            'table_id' => $table->id,
            'customer_name' => 'Reservation Test',
            'customer_email' => 'guest@example.com',
            'customer_phone' => '1234567890',
            'guests' => 2,
            'reservation_date' => now()->toDateString(),
            'reservation_time' => '19:00',
            'status' => 'pending',
        ]);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/categories')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Entrees');

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/menu-items/{$menuItem->id}/toggle-featured")
            ->assertOk()
            ->assertJsonPath('data.is_featured', true);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/orders/stats')
            ->assertOk()
            ->assertJsonStructure(['performance', 'kitchen']);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/reservations/stats')
            ->assertOk()
            ->assertJsonPath('total', 1);
    }
}
