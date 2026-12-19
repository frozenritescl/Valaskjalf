<?php

namespace App\Filament\Resources\Rituals\Schemas;

use App\Models\Ritual;
use App\Support\Uploads;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use App\Support\YouTube;
use Filament\Schemas\Schema;

class RitualForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Disco')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('number')
                            ->label('Número (romano)')
                            ->helperText('Ej: X. Es la URL del Ritual: /rituales/x')
                            ->required()
                            ->maxLength(12)
                            ->regex('/^[IVXLCDM]+$/i')
                            ->dehydrateStateUsing(fn (?string $state) => strtoupper((string) $state))
                            ->unique(ignoreRecord: true),
                        TextInput::make('position')
                            ->label('Orden')
                            ->helperText('El de orden más alto se muestra como el último Ritual.')
                            ->numeric()
                            ->minValue(1)
                            ->required()
                            ->default(fn () => (int) Ritual::withTrashed()->max('position') + 1)
                            ->unique(ignoreRecord: true),
                        TextInput::make('band')->label('Banda')->required()->maxLength(191),
                        TextInput::make('album')->label('Disco')->required()->maxLength(191),
                        TextInput::make('year')->label('Año')->numeric()->minValue(1960)->maxValue(2100)->required(),
                        Toggle::make('is_published')->label('Publicado')->default(true)->inline(false),
                        Textarea::make('summary')
                            ->label('Bajada para la portada')
                            ->helperText('Una línea. Se muestra en "Último Ritual" del inicio.')
                            ->maxLength(500)
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
                Section::make('Portada del disco')
                    ->columnSpan(1)
                    ->schema([
                        self::image('cover_image', 'Carátula')
                            ->helperText('La carátula original del disco, cuadrada. Se muestra en el inicio y en la lista de Rituales. Vacío = se usa la imagen de Instagram.'),
                    ]),
                Section::make('Imagen de Instagram')
                    ->columnSpan(1)
                    ->schema([
                        self::image('image_es', 'Versión en español'),
                        self::image('image_en', 'Versión en inglés'),
                        TextInput::make('youtube_url')
                            ->label('Video de YouTube (link)')
                            ->placeholder('https://www.youtube.com/watch?v=...')
                            ->helperText('Se muestra como reproductor bajo el texto, con el título "ESCÚCHALO". Vacío = no se muestra.')
                            ->maxLength(191)
                            ->rule(fn () => function (string $attribute, mixed $value, \Closure $fail): void {
                                if (filled($value) && YouTube::videoId($value) === null) {
                                    $fail('Pega un link de YouTube válido (youtube.com/watch?v=…, youtu.be/… o un Short).');
                                }
                            }),
                    ]),
                Section::make('Ficha')
                    ->description('La versión en inglés se muestra al tocar ENGLISH. Un dato en inglés vacío muestra el de español.')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Tabs::make('Ficha por idioma')->tabs([
                            Tab::make('Español')->columns(2)->schema([
                                TextInput::make('origin')->label('Origen')->maxLength(191),
                                TextInput::make('released')->label('Lanzamiento')->maxLength(191),
                                TextInput::make('recording')->label('Grabación')->maxLength(191),
                                TextInput::make('cover_credit')->label('Portada')->maxLength(191),
                                TextInput::make('lineup')->label('Formación')->maxLength(500)->columnSpanFull(),
                            ]),
                            Tab::make('English')->columns(2)->schema([
                                TextInput::make('origin_en')->label('Origin')->maxLength(191),
                                TextInput::make('released_en')->label('Released')->maxLength(191),
                                TextInput::make('recording_en')->label('Recording')->maxLength(191),
                                TextInput::make('cover_credit_en')->label('Cover')->maxLength(191),
                                TextInput::make('lineup_en')->label('Line-up')->maxLength(500)->columnSpanFull(),
                            ]),
                        ]),
                    ]),
                Tabs::make('Texto')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Español')->schema([
                            Textarea::make('text_es')->hiddenLabel()->rows(10)->helperText('Deja una línea en blanco entre párrafos.'),
                        ]),
                        Tab::make('English')->schema([
                            Textarea::make('text_en')->hiddenLabel()->rows(10),
                        ]),
                    ]),
            ]);
    }

    private static function image(string $field, string $label): FileUpload
    {
        return FileUpload::make($field)
            ->label($label)
            ->image()
            ->disk(Uploads::DISK)
            ->directory('rituals')
            ->optimized('cover')
            ->visibility('public')
            ->maxSize(4096)
            ->imagePreviewHeight('220');
    }
}
