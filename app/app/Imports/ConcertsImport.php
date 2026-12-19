<?php

namespace App\Imports;

use App\Models\Concert;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Throwable;

/**
 * Columns (heading row): fecha, hora, nombre, lugar, ciudad, link_entradas, descripcion.
 * Invalid rows are reported and skipped; an existing concert with the same date and name is not duplicated.
 */
class ConcertsImport implements SkipsEmptyRows, ToCollection, WithHeadingRow
{
    public int $created = 0;

    public int $duplicates = 0;

    /** @var array<int, string> */
    public array $errors = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $line = $index + 2;

            $data = [
                'date' => $this->parseDate($row['fecha'] ?? null),
                'time' => $this->parseTime($row['hora'] ?? null),
                'name' => trim((string) ($row['nombre'] ?? '')),
                'venue' => trim((string) ($row['lugar'] ?? '')),
                'city' => trim((string) ($row['ciudad'] ?? '')) ?: null,
                'tickets_url' => trim((string) ($row['link_entradas'] ?? '')) ?: null,
                'description' => trim((string) ($row['descripcion'] ?? '')) ?: null,
            ];

            $validator = Validator::make($data, [
                'date' => ['required', 'date'],
                'time' => ['nullable', 'date_format:H:i'],
                'name' => ['required', 'max:191'],
                'venue' => ['required', 'max:191'],
                'city' => ['nullable', 'max:100'],
                'tickets_url' => ['nullable', 'url', 'max:500'],
            ], [], [
                'date' => 'fecha', 'time' => 'hora', 'name' => 'nombre', 'venue' => 'lugar', 'city' => 'ciudad', 'tickets_url' => 'link de entradas',
            ]);

            if ($validator->fails()) {
                $this->errors[] = "Fila {$line}: ".implode(' ', $validator->errors()->all());

                continue;
            }

            $exists = Concert::withTrashed()
                ->whereDate('date', $data['date'])
                ->where('name', $data['name'])
                ->exists();

            if ($exists) {
                $this->duplicates++;

                continue;
            }

            Concert::query()->create($data + ['is_published' => true]);
            $this->created++;
        }
    }

    /** Accepts real Excel dates (serial numbers) and text as dd/mm/yyyy, dd-mm-yyyy or yyyy-mm-dd. */
    private function parseDate(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        try {
            if (is_numeric($value)) {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->toDateString();
            }

            $value = trim((string) $value);

            foreach (['d/m/Y', 'd-m-Y', 'Y-m-d', 'd/m/y'] as $format) {
                $date = Carbon::createFromFormat('!'.$format, $value);

                if ($date !== false && $date->format($format) === $value) {
                    return $date->toDateString();
                }
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }

    /** Accepts Excel time fractions and text like 21:00, 21.00 or 21. Empty means "to be confirmed". */
    private function parseTime(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        if (is_numeric($value) && (float) $value < 1) {
            $minutes = (int) round((float) $value * 24 * 60);

            return sprintf('%02d:%02d', intdiv($minutes, 60) % 24, $minutes % 60);
        }

        $value = str_replace(['.', 'h', 'hrs', ' '], [':', '', '', ''], strtolower(trim((string) $value)));

        if (preg_match('/^(\d{1,2})(?::(\d{2}))?$/', $value, $m)) {
            return sprintf('%02d:%02d', (int) $m[1], (int) ($m[2] ?? 0));
        }

        return $value;
    }
}
