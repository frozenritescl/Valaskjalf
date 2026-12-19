<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Commune;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Ropa', 'Discos', 'Comida', 'Tatuajes', 'Piercing', 'Peluquería', 'Otro'];
        $communes = ['Santiago Centro', 'Providencia', 'Ñuñoa', 'San Miguel', 'Maipú', 'Recoleta', 'Estación Central', 'La Florida', 'Puente Alto', 'Las Condes'];

        foreach ($categories as $i => $name) {
            Category::query()->firstOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'position' => $i + 1]);
        }

        foreach ($communes as $i => $name) {
            Commune::query()->firstOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'position' => $i + 1]);
        }
    }
}
