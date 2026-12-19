<?php

namespace App\Filament\Resources\Shops\Schemas;

use App\Enums\Role;
use App\Support\Uploads;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ShopForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Ficha')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('Nombre')->required()->maxLength(191)->columnSpanFull(),
                        Select::make('category_id')->label('Rubro')->relationship('category', 'name', fn (Builder $q) => $q->ordered())->required()->preload()
                            ->createOptionForm([TextInput::make('name')->label('Nombre')->required()->maxLength(100)]),
                        Select::make('commune_id')->label('Comuna')->relationship('commune', 'name', fn (Builder $q) => $q->ordered())->required()->searchable()->preload()
                            ->createOptionForm([TextInput::make('name')->label('Nombre')->required()->maxLength(100)]),
                        TextInput::make('tagline')->label('Bajada')->helperText('Una línea: qué venden.')->maxLength(300)->columnSpanFull(),
                        Textarea::make('description')->label('Descripción')->rows(4)->columnSpanFull(),
                        TextInput::make('address')->label('Dirección')->maxLength(191),
                        TextInput::make('opening_hours')->label('Horario')->maxLength(191),
                        TextInput::make('instagram')->label('Instagram')->prefix('@')->maxLength(100)
                            ->dehydrateStateUsing(fn (?string $state) => $state ? ltrim(trim($state), '@') : null),
                        TextInput::make('whatsapp')->label('WhatsApp')->tel()->placeholder('+56 9 1234 5678')->maxLength(30),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logo')
                            ->image()
                            ->avatar()
                            ->imageEditor()
                            ->disk(Uploads::DISK)
                            ->directory('shops')
                            ->optimized('logo')
                            ->visibility('public')
                            ->maxSize(2048),
                        Toggle::make('is_active')->label('Visible en el sitio')->default(true),
                        Toggle::make('is_featured')->label('Destacada en el banner')->live(),
                        TextInput::make('banner_position')
                            ->label('Orden en el banner')
                            ->numeric()
                            ->minValue(1)
                            ->visible(fn (Get $get) => (bool) $get('is_featured')),
                        Select::make('user_id')
                            ->label('Cuenta de la tienda')
                            ->helperText('Usuario con rol Tienda que administra esta ficha desde /tienda.')
                            ->relationship('user', 'email', fn (Builder $q) => $q->where('role', Role::Shop))
                            ->searchable()
                            ->preload()
                            ->unique(ignoreRecord: true),
                    ]),
            ]);
    }
}
