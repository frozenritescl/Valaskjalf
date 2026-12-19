<?php

namespace App\Filament\Resources\ShopApplications\Schemas;

use App\Enums\ApplicationStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ShopApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Lo que mandaron')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('shop_name')->label('Tienda')->disabled(),
                        TextInput::make('contact_name')->label('Nombre')->disabled(),
                        TextInput::make('email')->label('Correo')->disabled(),
                        TextInput::make('instagram')->label('Instagram')->disabled(),
                        TextInput::make('category')->label('Rubro')->disabled(),
                        TextInput::make('commune')->label('Comuna')->disabled(),
                        Textarea::make('message')->label('Mensaje')->disabled()->rows(5)->columnSpanFull(),
                    ]),
                Section::make('Seguimiento')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('status')->label('Estado')->options(ApplicationStatus::class)->required(),
                        Textarea::make('notes')->label('Notas internas')->rows(6),
                    ]),
            ]);
    }
}
