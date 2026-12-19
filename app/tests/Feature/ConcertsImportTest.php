<?php

namespace Tests\Feature;

use App\Imports\ConcertsImport;
use App\Models\Concert;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class ConcertsImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_imports_valid_rows_skips_duplicates_and_reports_errors(): void
    {
        Concert::query()->create(['date' => '2027-01-22', 'name' => 'Blaze Bayley', 'venue' => 'Sala Metrónomo']);

        $csv = tempnam(sys_get_temp_dir(), 'imp').'.csv';
        file_put_contents($csv, implode("\n", [
            'Fecha,Hora,Nombre,Lugar,Ciudad,Link entradas,Descripcion',
            '15/01/2027,21:00,Avatar,Teatro Cariola,Santiago,https://example.com/avatar,',
            '22/01/2027,,Blaze Bayley,Sala Metrónomo,Santiago,,',
            '31/02/2027,20:00,Fecha mala,Lugar,,,',
            '20/01/2027,20.30,Hellripper,Sala RBX,Ñuñoa,no-es-url,',
            '',
        ]));

        $import = new ConcertsImport;
        Excel::import($import, $csv);

        $this->assertSame(1, $import->created);
        $this->assertSame(1, $import->duplicates);
        $this->assertCount(2, $import->errors);
        $this->assertStringContainsString('Fila 4', $import->errors[0]);
        $this->assertStringContainsString('Fila 5', $import->errors[1]);

        $avatar = Concert::query()->where('name', 'Avatar')->first();
        $this->assertSame('2027-01-15', $avatar->date->toDateString());
        $this->assertSame('21:00', $avatar->timeLabel());
        $this->assertSame(2, Concert::query()->count());
    }
}
