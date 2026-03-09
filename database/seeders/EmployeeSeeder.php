<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $techDept = \App\Models\Department::where('name', 'Tecnología')->first();
        
        if ($techDept) {
            \App\Models\Employee::create([
                'name' => 'Elys Martinez',
                'department_id' => $techDept->id,
            ]);
        }
    }
}
