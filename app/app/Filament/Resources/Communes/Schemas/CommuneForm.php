<?php

namespace App\Filament\Resources\Communes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CommuneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nombre')->required()->maxLength(100)->unique(ignoreRecord: true),
                TextInput::make('position')->label('Orden')->numeric()->minValue(0)->default(0),
            ]);
    }
}
