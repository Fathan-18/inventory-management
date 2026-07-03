<?php

namespace Database\Seeders;

use App\Models\InventoryStatus;
use Illuminate\Database\Seeder;

class InventoryStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            'Baik',
            'Rusak',
            'Dilelang',
            'Tidak Dipakai',
        ];

        foreach ($statuses as $status) {
            InventoryStatus::create(['name' => $status]);
        }
    }
}
