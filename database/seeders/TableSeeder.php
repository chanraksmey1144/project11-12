<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [];

        // Create 20 tables
        for ($i = 1; $i <= 20; $i++) {
            $capacity = match ($i % 3) {
                0 => 2,
                1 => 4,
                default => 6,
            };

            $tables[] = [
                'name' => 'Table '.$i,
                'capacity' => $capacity,
                'status' => 'available',
                'qr_code' => 'TABLE_'.$i.'_QR_CODE',
            ];
        }

        foreach ($tables as $table) {
            Table::updateOrCreate(['name' => $table['name']], $table);
        }
    }
}
