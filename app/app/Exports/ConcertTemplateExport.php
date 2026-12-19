<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Blank import template with one sample row, so the expected format is obvious. */
class ConcertTemplateExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles
{
    public function headings(): array
    {
        return ['Fecha', 'Hora', 'Nombre', 'Lugar', 'Ciudad', 'Link entradas', 'Descripcion'];
    }

    public function array(): array
    {
        return [
            ['22/01/2027', '21:00', 'Blaze Bayley', 'Sala Metrónomo', 'Santiago', 'https://www.ejemplo.cl/entradas', 'Borra esta fila de ejemplo antes de importar.'],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
