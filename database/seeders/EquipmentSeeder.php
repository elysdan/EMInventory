<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $elys = \App\Models\Employee::where('name', 'Elys Martinez')->first();
        $catMonitor = \App\Models\Category::where('name', 'Monitores')->first();
        $catTeclado = \App\Models\Category::where('name', 'Teclados')->first();
        $catMouse = \App\Models\Category::where('name', 'Mouse')->first();
        $catCPU = \App\Models\Category::where('name', 'CPU')->first();

        if ($elys) {
            \App\Models\Equipment::create([
                'category_id' => $catMonitor->id,
                'employee_id' => $elys->id,
                'brand' => 'LG',
                'model' => '25 pulgadas',
                'serial_number' => 'x0123xxx',
                'specs' => 'Monitor LG de 25 pulgadas'
            ]);

            \App\Models\Equipment::create([
                'category_id' => $catTeclado->id,
                'employee_id' => $elys->id,
                'brand' => 'HP',
                'model' => 'Genérico',
                'serial_number' => 't098112',
                'specs' => 'Teclado HP estándar'
            ]);

            \App\Models\Equipment::create([
                'category_id' => $catMouse->id,
                'employee_id' => $elys->id,
                'brand' => 'Red Dragon',
                'model' => 'M98261',
                'serial_number' => 'm98261xxx',
                'specs' => 'Mouse gamer Red Dragon'
            ]);

            \App\Models\Equipment::create([
                'category_id' => $catCPU->id,
                'employee_id' => $elys->id,
                'brand' => 'Dell',
                'model' => 'Optiplex',
                'serial_number' => 'c98716tga',
                'specs' => 'CPU Dell, 1TB de almacenamiento, 8GB de RAM'
            ]);
        }
    }
}
