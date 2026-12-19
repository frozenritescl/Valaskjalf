<?php

namespace App\Filament\Resources\Rituals\Tables;

use App\Support\Uploads;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class RitualsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position', 'desc')
            ->columns([
                ImageColumn::make('image_es')->label('')->disk(Uploads::DISK)->imageHeight(48),
                TextColumn::make('number')->label('N°')->sortable(query: fn ($query, $direction) => $query->orderBy('position', $direction)),
                TextColumn::make('band')->label('Banda')->searchable(),
                TextColumn::make('album')->label('Disco')->searchable(),
                TextColumn::make('year')->label('Año')->sortable(),
                TextColumn::make('text_es')
                    ->label('Texto')
                    ->state(fn ($record) => filled($record->text_es) ? 'Listo' : 'Falta')
                    ->badge()
                    ->color(fn (string $state) => $state === 'Listo' ? 'success' : 'warning'),
                ToggleColumn::make('is_published')->label('Publicado'),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('Ver')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => route('rituales.show', $record->slug()), shouldOpenInNewTab: true)
                    ->visible(fn ($record) => $record->is_published && ! $record->trashed()),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }
}
