<?php

namespace Database\Seeders;

use App\Models\Concert;
use Illuminate\Database\Seeder;

/** The ten dates shown in the mockup. Times left as [Hora] there are stored empty. */
class ConcertSeeder extends Seeder
{
    public function run(): void
    {
        $concerts = [
            ['2026-12-17', '20:00', 'Ellende + Thyrfing', 'Lugar por confirmar', 'Santiago'],
            ['2026-12-18', '19:00', 'Cumbre del Metal Chileno', 'Teatro Cariola, San Diego 246', 'Santiago Centro'],
            ['2027-01-08', null, 'Necrosis', 'Teatro Cariola', 'Santiago'],
            ['2027-01-15', null, 'Avatar', 'Teatro Cariola', 'Santiago'],
            ['2027-01-16', null, 'Geoff Tate · Operation: Mindcrime', 'Teatro Cariola', 'Santiago'],
            ['2027-01-20', null, 'Hellripper', 'Sala RBX', 'Ñuñoa'],
            ['2027-01-22', '21:00', 'Blaze Bayley', 'Sala Metrónomo', 'Santiago'],
            ['2027-01-29', null, 'Clouds + Mar de Grises', 'Por confirmar', 'Concepción'],
            ['2027-01-30', null, 'Clouds + Mar de Grises', 'Teatro Cariola', 'Santiago'],
            ['2027-01-30', null, 'Warlock Corpse', 'Club Freedom', 'Recoleta'],
        ];

        foreach ($concerts as [$date, $time, $name, $venue, $city]) {
            $exists = Concert::query()->whereDate('date', $date)->where('name', $name)->exists();

            if (! $exists) {
                Concert::query()->create(['date' => $date, 'name' => $name, 'time' => $time, 'venue' => $venue, 'city' => $city, 'is_published' => true]);
            }
        }
    }
}
