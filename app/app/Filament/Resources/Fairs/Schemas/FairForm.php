<?php

namespace App\Filament\Resources\Fairs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FairForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')->label('Nombre')->required()->maxLength(191),
                        DatePicker::make('date')->label('Fecha')->required()->native(false)->displayFormat('d/m/Y'),
                        TextInput::make('venue')->label('Lugar y dirección')->required()->maxLength(191)->columnSpanFull(),
                        Textarea::make('description')->label('Detalle')->helperText('Ej: quién organiza.')->rows(3)->columnSpanFull(),
                        Toggle::make('is_published')->label('Publicada')->default(true),
                    ]),
            ]);
    }
}
