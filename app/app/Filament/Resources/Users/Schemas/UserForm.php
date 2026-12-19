<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\Role;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        $isSelf = fn ($record) => $record?->is(auth()->user());

        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')->label('Nombre')->required()->maxLength(191),
                        TextInput::make('email')->label('Correo')->email()->required()->maxLength(191)->unique(ignoreRecord: true),
                        Select::make('role')
                            ->label('Rol')
                            ->options(Role::class)
                            ->required()
                            ->default(Role::Editor)
                            ->disabled($isSelf)
                            ->helperText('Super admin: todo. Editor: rituales, conciertos, ferias y textos. Moderador: tiendas, publicaciones y solicitudes. Tienda: solo su ficha en /tienda.'),
                        Toggle::make('is_active')->label('Activo')->default(true)->inline(false)->disabled($isSelf),
                        TextInput::make('password')
                            ->label(fn (string $operation) => $operation === 'create' ? 'Contraseña' : 'Nueva contraseña')
                            ->password()
                            ->revealable()
                            ->rule(Password::min(10))
                            ->required(fn (string $operation) => $operation === 'create')
                            ->dehydrated(fn (?string $state) => filled($state))
                            ->helperText(fn (string $operation) => $operation === 'edit' ? 'Déjala vacía para no cambiarla.' : 'Mínimo 10 caracteres.'),
                    ]),
            ]);
    }
}
