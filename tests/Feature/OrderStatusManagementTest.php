<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Table;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStatusManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_served_order_releases_table_when_no_other_active_orders_exist(): void
    {
        $table = Table::create([
            'name' => 'A1',
            'capacity' => 4,
            'status' => 'occupied',
        ]);

        $order = $this->createDineInOrder($table, 'pending');

        app(OrderService::class)->updateStatus($order, 'served');

        $this->assertSame('available', $table->fresh()->status);
    }

    public function test_served_order_keeps_table_occupied_when_other_active_orders_exist(): void
    {
        $table = Table::create([
            'name' => 'A2',
            'capacity' => 4,
            'status' => 'occupied',
        ]);

        $firstOrder = $this->createDineInOrder($table, 'pending');
        $secondOrder = $this->createDineInOrder($table, 'confirmed');

        app(OrderService::class)->updateStatus($firstOrder, 'served');

        $this->assertSame('occupied', $table->fresh()->status);

        app(OrderService::class)->updateStatus($secondOrder, 'cancelled');

        $this->assertSame('available', $table->fresh()->status);
    }

    public function test_marking_order_paid_does_not_release_table(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $table = Table::create([
            'name' => 'A3',
            'capacity' => 4,
            'status' => 'occupied',
        ]);
        $order = $this->createDineInOrder($table, 'pending');

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-payment', $order), [
                'payment_status' => 'paid',
            ])
            ->assertRedirect();

        $this->assertSame('occupied', $table->fresh()->status);
    }

    protected function createDineInOrder(Table $table, string $status): Order
    {
        return Order::create([
            'order_number' => Order::generateOrderNumber(),
            'table_id' => $table->id,
            'type' => 'dine_in',
            'status' => $status,
            'payment_status' => 'unpaid',
            'payment_method' => 'cash',
            'subtotal' => 100,
            'tax' => 10,
            'total' => 110,
            'customer_name' => 'Walk-in',
            'customer_phone' => '0000000000',
        ]);
    }
}
