<?php

namespace Database\Seeders;

use App\Models\Fair;
use Illuminate\Database\Seeder;

class FairSeeder extends Seeder
{
    public function run(): void
    {
        $fairs = [
            ['2026-12-19', 'Feria de Venta e Intercambio', "Rocka Rolla's Restobar, Cumming 78", "Organiza R'lyeh Distro. La última del año."],
            ['2027-01-30', 'Devotos de Satanás', 'El Parrón, Santa Rosa 2135', null],
        ];

        foreach ($fairs as [$date, $name, $venue, $description]) {
            $exists = Fair::query()->whereDate('date', $date)->where('name', $name)->exists();

            if (! $exists) {
                Fair::query()->create(['date' => $date, 'name' => $name, 'venue' => $venue, 'description' => $description, 'is_published' => true]);
            }
        }
    }
}
