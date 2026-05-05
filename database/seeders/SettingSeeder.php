<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'Restaurant Ordering System'],
            ['key' => 'site_tagline', 'value' => 'Delicious Food, Fast Service'],
            ['key' => 'currency', 'value' => '$'],
            ['key' => 'phone', 'value' => '+1-800-123-4567'],
            ['key' => 'address', 'value' => '123 Restaurant Street, City, State 12345'],
            ['key' => 'home_hero_eyebrow', 'value' => 'Now Accepting Reservations'],
            ['key' => 'home_hero_title', 'value' => 'Dining that'],
            ['key' => 'home_hero_highlight', 'value' => 'feels magic.'],
            ['key' => 'home_hero_description', 'value' => 'Experience a new era of gastronomy. Browse our visual menu, discover chef-curated masterpieces, and secure your table with a single touch.'],
            ['key' => 'home_special_label', 'value' => 'Weekly Special'],
            ['key' => 'home_special_title', 'value' => 'Pan-Seared Sea Bass'],
            ['key' => 'max_party_size', 'value' => '20'],
            ['key' => 'tax_rate', 'value' => '0.10'],
            ['key' => 'delivery_fee', 'value' => '5.00'],
            ['key' => 'min_delivery_amount', 'value' => '15.00'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
