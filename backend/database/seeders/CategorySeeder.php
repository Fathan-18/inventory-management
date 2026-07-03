<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Elektronik',
            'Furnitur',
            'Kendaraan',
            'Alat Tulis',
            'Peralatan Kantor',
            'Lainnya',
        ];

        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
