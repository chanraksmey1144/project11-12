<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_settings()
    {
        $this->getJson('/api/v1/settings')->assertStatus(401);
    }

    public function test_admin_can_view_and_update_settings()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // seed a setting
        Setting::create(['key' => 'site_name', 'value' => 'Testaurant']);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/settings')
            ->assertStatus(200)
            ->assertJsonPath('data.site_name', 'Testaurant');

        $this->actingAs($admin, 'sanctum')
            ->putJson('/api/v1/settings', ['site_name' => 'NewName'])
            ->assertStatus(200)
            ->assertJson(['message' => 'Settings updated']);

        $this->assertDatabaseHas('settings', ['key' => 'site_name', 'value' => 'NewName']);
    }

    public function test_non_staff_forbidden_to_update()
    {
        $user = User::factory()->create(['role' => 'customer']);

        $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/settings', ['site_name' => 'Hacked'])
            ->assertStatus(403);
    }
}
