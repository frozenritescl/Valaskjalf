<?php

namespace Database\Seeders;

use App\Models\Ritual;
use App\Support\Uploads;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class RitualSeeder extends Seeder
{
    public function run(): void
    {
        $rituals = [
            ['I', 'Immortal', 'At the Heart of Winter', 1999],
            ['II', 'Darkthrone', 'A Blaze in the Northern Sky', 1992],
            ['III', 'Dissection', 'The Somberlain', 1993],
            ['IV', 'Mayhem', 'De Mysteriis Dom Sathanas', 1994],
            ['V', 'Bathory', 'Under the Sign of the Black Mark', 1987],
            ['VI', 'Satyricon', 'Dark Medieval Times', 1993],
            ['VII', 'Emperor', 'In the Nightside Eclipse', 1994],
            ['VIII', 'Dark Funeral', 'The Secrets of the Black Arts', 1996],
            ['IX', 'Enslaved', 'Frost', 1994],
        ];

        foreach ($rituals as $i => [$number, $band, $album, $year]) {
            Ritual::query()->firstOrCreate(
                ['number' => $number],
                ['position' => $i + 1, 'band' => $band, 'album' => $album, 'year' => $year, 'is_published' => true],
            );
        }

        $nine = Ritual::query()->where('number', 'IX')->first();

        if ($nine && blank($nine->text_es)) {
            $nine->update([
                'summary' => 'Segundo disco de Enslaved, grabado en Grieghallen con Pytten.',
                'origin' => 'Haugesund, Noruega · 1991',
                'released' => '4 de agosto de 1994 · Osmose Productions',
                'recording' => 'Junio y julio de 1994 · Grieghallen, Bergen · con Pytten',
                'lineup' => 'Grutle Kjellson: voz, bajo · Ivar Bjørnson: guitarra, electrónica · Trym Torson: batería',
                'cover_credit' => 'Foto de Svein Grønvold',
                'text_es' => "Segundo disco de Enslaved, y el segundo que sacaron el mismo 1994, después de Vikingligr Veldi. Salió por Osmose, con Grutle Kjellson en voz y bajo, Ivar Bjørnson en guitarra y electrónica, y Trym Torson en la batería.\n\nSe grabó en junio y julio del 94 en Grieghallen con Pytten, el mismo estudio de De Mysteriis y de In the Nightside Eclipse, y el mismo Pytten toca bajo sin trastes en Yggdrasil.\n\nAcá manda la mitología nórdica . . . Loke, Fenris, Jotunblod, Wotan.",
                'text_en' => "Enslaved's second album, and their second one in 1994, right after Vikingligr Veldi. Released through Osmose, with Grutle Kjellson on vocals and bass, Ivar Bjørnson on guitar and electronics, and Trym Torson on drums.\n\nRecorded in June and July '94 at Grieghallen with Pytten, the same studio behind De Mysteriis and In the Nightside Eclipse, and Pytten himself plays fretless bass on Yggdrasil.\n\nNorse myth rules here . . . Loke, Fenris, Jotunblod, Wotan.",
                'image_es' => $this->existing('rituals/ritual-ix-frost-es.png'),
                'image_en' => $this->existing('rituals/ritual-ix-frost-en.png'),
            ]);
        }
    }

    /** Only reference the Instagram images once they have been copied to public/uploads/rituals. */
    private function existing(string $path): ?string
    {
        return Storage::disk(Uploads::DISK)->exists($path) ? $path : null;
    }
}
