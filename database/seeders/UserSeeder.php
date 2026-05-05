<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@restaurant.local'],
            [
                'name' => 'Admin User',
                'email' => 'admin@restaurant.local',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '555-0001',
                'address' => '123 Admin Street',
            ]
        );

        // Create staff user
        User::updateOrCreate(
            ['email' => 'staff@restaurant.local'],
            [
                'name' => 'Staff User',
                'email' => 'staff@restaurant.local',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '555-0002',
                'address' => '456 Staff Avenue',
            ]
        );

        // Create customer users
        for ($i = 1; $i <= 5; $i++) {
            User::updateOrCreate(
                ['email' => "customer{$i}@restaurant.local"],
                [
                    'name' => "Customer {$i}",
                    'email' => "customer{$i}@restaurant.local",
                    'password' => Hash::make('password'),
                    'role' => 'customer',
                    'phone' => '555-'.str_pad($i, 4, '0', STR_PAD_LEFT),
                    'address' => "{$i}00 Customer Street",
                ]
            );
        }
    }
}
