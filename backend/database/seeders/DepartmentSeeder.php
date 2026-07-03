<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'IT',
            'Human Resources',
            'Finance',
            'Operations',
            'Marketing',
        ];

        foreach ($departments as $department) {
            Department::query()->firstOrCreate(['name' => $department]);
        }
    }
}
