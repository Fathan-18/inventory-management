<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            'Manager',
            'Supervisor',
            'Staff',
            'Intern',
            'Director',
        ];

        foreach ($positions as $position) {
            Position::query()->firstOrCreate(['name' => $position]);
        }
    }
}
