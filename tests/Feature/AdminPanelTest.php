<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_settings_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertViewIs('admin.setting.index');
    }

    public function test_admin_can_open_order_dashboard_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.dashboard'))
            ->assertOk()
            ->assertViewIs('admin.orders.dashboard');
    }

    public function test_admin_can_open_category_page_in_edit_mode(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $category = Category::create([
            'name' => 'Dinner',
            'slug' => 'dinner',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.categories.index', ['edit' => $category->id]))
            ->assertOk()
            ->assertViewIs('admin.category')
            ->assertSee('Edit Category')
            ->assertSee(route('admin.categories.update', $category), false)
            ->assertSee('value="Dinner"', false)
            ->assertSee('value="4"', false);
    }

    public function test_admin_can_update_category_from_form(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $category = Category::create([
            'name' => 'Lunch',
            'slug' => 'lunch',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Late Night',
                'sort_order' => 7,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Late Night',
            'slug' => 'late-night',
            'sort_order' => 7,
            'is_active' => false,
        ]);
    }
}
