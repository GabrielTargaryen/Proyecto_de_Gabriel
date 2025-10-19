<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;
use App\Models\Categoria;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        //
    Categoria::factory()
    ->count(5)
    ->has(Producto::factory()->count(8), 'productos') // importante: indica el nombre de la relación
    ->create();

    }
}
