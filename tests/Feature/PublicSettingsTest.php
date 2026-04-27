<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_fetch_public_settings()
    {
        Setting::create(['key' => 'site_name', 'value' => 'PublicName']);

        $this->getJson('/api/v1/public-settings')
            ->assertStatus(200)
            ->assertJsonPath('data.site_name', 'PublicName');
    }
}
