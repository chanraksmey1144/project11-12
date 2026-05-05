<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomeSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_uses_saved_home_settings(): void
    {
        Setting::create(['key' => 'home_hero_eyebrow', 'value' => 'Fresh Daily']);
        Setting::create(['key' => 'home_hero_title', 'value' => 'Cambodia Taste']);
        Setting::create(['key' => 'home_hero_highlight', 'value' => 'served hot.']);
        Setting::create(['key' => 'home_hero_description', 'value' => 'Custom home copy from settings.']);
        Setting::create(['key' => 'home_special_label', 'value' => 'Chef Pick']);
        Setting::create(['key' => 'home_special_title', 'value' => 'Lok Lak']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Fresh Daily')
            ->assertSee('Cambodia Taste')
            ->assertSee('served hot.')
            ->assertSee('Custom home copy from settings.')
            ->assertSee('Chef Pick')
            ->assertSee('Lok Lak');
    }

    public function test_admin_can_update_home_settings_and_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.settings.update'), [
                'site_name' => 'Testaurant',
                'site_tagline' => 'Fast and warm',
                'phone' => '123',
                'currency' => '$',
                'address' => 'Main Street',
                'max_party_size' => 8,
                'interval' => 30,
                'home_hero_eyebrow' => 'Open Tonight',
                'home_hero_title' => 'New Home Title',
                'home_hero_highlight' => 'from settings.',
                'home_hero_description' => 'Updated description.',
                'home_special_label' => 'Tonight',
                'home_special_title' => 'Amok',
                'home_hero_image' => $this->fakePngUpload(),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('settings', ['key' => 'home_hero_title', 'value' => 'New Home Title']);
        $this->assertDatabaseHas('settings', ['key' => 'home_special_title', 'value' => 'Amok']);

        $path = Setting::where('key', 'home_hero_image')->value('value');
        $this->assertNotEmpty($path);
        Storage::disk('public')->assertExists($path);
    }

    private function fakePngUpload(): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'home-hero-');

        file_put_contents(
            $path,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII=')
        );

        return new UploadedFile($path, 'hero.png', 'image/png', null, true);
    }
}
