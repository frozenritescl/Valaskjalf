<?php

namespace App\Filament\Resources\Concerts\Pages;

use App\Exports\ConcertTemplateExport;
use App\Filament\Resources\Concerts\ConcertResource;
use App\Imports\ConcertsImport;
use App\Models\Concert;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Maatwebsite\Excel\Facades\Excel;

class ListConcerts extends ListRecords
{
    protected static string $resource = ConcertResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                Action::make('import')
                    ->label('Importar desde Excel')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->modalDescription('Columnas: Fecha (dd/mm/aaaa), Hora, Nombre, Lugar, Ciudad, Link entradas, Descripcion. Las filas repetidas (misma fecha y nombre) se saltan.')
                    ->modalSubmitActionLabel('Importar')
                    ->schema([
                        FileUpload::make('file')
                            ->label('Archivo')
                            ->disk('local')
                            ->directory('imports')
                            ->acceptedFileTypes([
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-excel',
                                'text/csv',
                                'text/plain',
                            ])
                            ->maxSize(5120)
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        $path = Storage::disk('local')->path($data['file']);
                        $import = new ConcertsImport;

                        try {
                            Excel::import($import, $path);
                        } finally {
                            Storage::disk('local')->delete($data['file']);
                        }

                        $body = "Creados: {$import->created}. Repetidos (saltados): {$import->duplicates}.";

                        if ($import->errors) {
                            $body .= "\n\nCon errores (no se cargaron):\n".implode("\n", array_slice($import->errors, 0, 15));
                            if (count($import->errors) > 15) {
                                $body .= "\n… y ".(count($import->errors) - 15).' más.';
                            }
                        }

                        Notification::make()
                            ->title('Importación terminada')
                            ->body(new HtmlString(nl2br(e($body))))
                            ->status($import->errors ? 'warning' : 'success')
                            ->persistent()
                            ->send();
                    })
                    ->visible(fn () => auth()->user()->can('create', Concert::class)),
                Action::make('template')
                    ->label('Descargar plantilla')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(fn () => Excel::download(new ConcertTemplateExport, 'plantilla-conciertos.xlsx')),
            ])
                ->label('Excel')
                ->icon('heroicon-o-table-cells')
                ->button()
                ->color('gray'),
            CreateAction::make(),
        ];
    }
}
