<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PublicCatalogVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_only_shows_items_from_active_categories(): void
    {
        $activeCategory = Category::create([
            'name' => 'Mains',
            'slug' => 'mains',
            'is_active' => true,
        ]);

        $inactiveCategory = Category::create([
            'name' => 'Secret Menu',
            'slug' => 'secret-menu',
            'is_active' => false,
        ]);

        $visibleItem = MenuItem::create([
            'category_id' => $activeCategory->id,
            'name' => 'Green Curry',
            'slug' => 'green-curry',
            'price' => 12.50,
            'is_featured' => true,
            'is_available' => true,
            'preparation_time' => 15,
        ]);

        $hiddenItem = MenuItem::create([
            'category_id' => $inactiveCategory->id,
            'name' => 'Secret Curry',
            'slug' => 'secret-curry',
            'price' => 13.50,
            'is_featured' => true,
            'is_available' => true,
            'preparation_time' => 15,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText($visibleItem->name)
            ->assertDontSeeText($hiddenItem->name);

        $this->get(route('menu.index'))
            ->assertOk()
            ->assertSeeText($visibleItem->name)
            ->assertDontSeeText($hiddenItem->name);

        $this->getJson('/api/v1/menu-items')
            ->assertOk()
            ->assertJsonFragment(['slug' => $visibleItem->slug])
            ->assertJsonMissing(['slug' => $hiddenItem->slug]);
    }

    public function test_public_item_detail_pages_require_public_visibility(): void
    {
        $activeCategory = Category::create([
            'name' => 'Desserts',
            'slug' => 'desserts',
            'is_active' => true,
        ]);

        $inactiveCategory = Category::create([
            'name' => 'Archive',
            'slug' => 'archive',
            'is_active' => false,
        ]);

        $inactiveCategoryItem = MenuItem::create([
            'category_id' => $inactiveCategory->id,
            'name' => 'Archived Cake',
            'slug' => 'archived-cake',
            'price' => 7.50,
            'is_available' => true,
            'preparation_time' => 10,
        ]);

        $unavailableItem = MenuItem::create([
            'category_id' => $activeCategory->id,
            'name' => 'Sold Out Tart',
            'slug' => 'sold-out-tart',
            'price' => 8.50,
            'is_available' => false,
            'preparation_time' => 10,
        ]);

        $this->get(route('menu.show', $inactiveCategoryItem))->assertNotFound();
        $this->get(route('menu.show', $unavailableItem))->assertNotFound();

        $this->getJson('/api/v1/menu-items/'.$inactiveCategoryItem->slug)->assertNotFound();
        $this->getJson('/api/v1/menu-items/'.$unavailableItem->slug)->assertNotFound();
    }

    public function test_cart_rejects_items_from_inactive_categories(): void
    {
        $inactiveCategory = Category::create([
            'name' => 'Hidden Specials',
            'slug' => 'hidden-specials',
            'is_active' => false,
        ]);

        $hiddenItem = MenuItem::create([
            'category_id' => $inactiveCategory->id,
            'name' => 'Chef Secret',
            'slug' => 'chef-secret',
            'price' => 18.00,
            'is_available' => true,
            'preparation_time' => 20,
        ]);

        $this->from(route('menu.index'))
            ->post(route('cart.add'), [
                'menu_item_id' => $hiddenItem->id,
                'quantity' => 1,
            ])
            ->assertRedirect(route('menu.index'))
            ->assertSessionHasErrors('menu_item_id');

        $this->assertEmpty(session('cart', []));
    }

    public function test_web_order_submission_rejects_hidden_cart_items(): void
    {
        $user = User::factory()->create();

        $inactiveCategory = Category::create([
            'name' => 'Limited',
            'slug' => 'limited',
            'is_active' => false,
        ]);

        $hiddenItem = MenuItem::create([
            'category_id' => $inactiveCategory->id,
            'name' => 'Limited Dish',
            'slug' => 'limited-dish',
            'price' => 19.00,
            'is_available' => true,
            'preparation_time' => 18,
        ]);

        $this->withSession([
            'cart' => [
                $hiddenItem->id => [
                    'menu_item_id' => $hiddenItem->id,
                    'name' => $hiddenItem->name,
                    'unit_price' => 19.00,
                    'quantity' => 1,
                ],
            ],
        ]);

        $this->actingAs($user)
            ->post(route('orders.store'), [
                'type' => 'takeaway',
                'customer_name' => 'Test Customer',
                'customer_phone' => '0123456789',
                'payment_method' => 'cash',
            ])
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_api_order_submission_rejects_hidden_items(): void
    {
        $user = User::factory()->create();

        $inactiveCategory = Category::create([
            'name' => 'Chef Table',
            'slug' => 'chef-table',
            'is_active' => false,
        ]);

        $hiddenItem = MenuItem::create([
            'category_id' => $inactiveCategory->id,
            'name' => 'Invite Only Dish',
            'slug' => 'invite-only-dish',
            'price' => 22.00,
            'is_available' => true,
            'preparation_time' => 20,
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/orders', [
            'type' => 'takeaway',
            'customer_name' => 'API Customer',
            'customer_phone' => '0999999999',
            'payment_method' => 'cash',
            'items' => [
                [
                    'menu_item_id' => $hiddenItem->id,
                    'quantity' => 1,
                ],
            ],
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('items');
    }
}
