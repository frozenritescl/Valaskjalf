<?php

namespace App\Filament\Resources\Concerts\Schemas;

use App\Support\Uploads;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ConcertForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('Bandas / nombre')->required()->maxLength(191)->columnSpanFull(),
                        DatePicker::make('date')->label('Fecha')->required()->native(false)->displayFormat('d/m/Y'),
                        TimePicker::make('time')->label('Hora')->seconds(false)->helperText('Déjala vacía si no está confirmada.'),
                        TextInput::make('venue')->label('Lugar')->required()->maxLength(191),
                        TextInput::make('city')->label('Comuna / ciudad')->maxLength(100),
                        TextInput::make('tickets_url')
                            ->label('Link de entradas')
                            ->helperText('Si lo dejas vacío, el botón lleva a la página del concierto.')
                            ->url()
                            ->maxLength(500)
                            ->columnSpanFull(),
                        Textarea::make('description')->label('Descripción')->rows(4)->columnSpanFull(),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Afiche')
                            ->image()
                            ->disk(Uploads::DISK)
                            ->directory('concerts')
                            ->optimized('cover')
                            ->visibility('public')
                            ->maxSize(4096),
                        FileUpload::make('band_logos')
                            ->label('Logos de las bandas')
                            ->helperText('Uno o varios, en el orden en que tocan. Se ven chicos junto a la fecha. Mejor PNG con fondo transparente y tinta oscura.')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->maxFiles(8)
                            ->disk(Uploads::DISK)
                            ->directory('concerts/logos')
                            ->optimized('logo')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->panelLayout('grid')
                            ->imagePreviewHeight('80'),
                        Toggle::make('is_published')->label('Publicado')->default(true),
                    ]),
            ]);
    }
}
