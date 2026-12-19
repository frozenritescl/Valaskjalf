<?php

namespace App\Filament\Tienda\Resources\Posts\Tables;

use App\Support\Uploads;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MyPostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Todavía no mandas publicaciones')
            ->emptyStateDescription('Cuéntanos tus novedades: productos nuevos, horarios, descuentos para los conciertos.')
            ->columns([
                ImageColumn::make('image')->label('')->disk(Uploads::DISK)->imageHeight(48),
                TextColumn::make('body')->label('Texto')->limit(90)->wrap(),
                TextColumn::make('status')->label('Estado')->badge(),
                TextColumn::make('rejection_reason')->label('Motivo')->placeholder('—')->wrap()->color('danger'),
                TextColumn::make('created_at')->label('Enviada')->dateTime('d/m/Y'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
