<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            CategorySeeder::class,
            DepartmentSeeder::class,
            EmployeeSeeder::class,
            EquipmentSeeder::class,
        ]);
        
        $adminUser = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@inventario.tech',
            'password' => bcrypt('postgres'),
        ]);

        if ($adminUser) {
            $adminUser->assignRole('Admin');
        }
    }
}
