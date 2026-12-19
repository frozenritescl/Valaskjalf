<?php

namespace App\Filament\Resources\Concerts\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\ReplicateAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ConcertsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('date')
            ->columns([
                TextColumn::make('date')->label('Fecha')->date('d/m/Y')->sortable()
                    ->color(fn ($record) => $record->date->lt(today()) ? 'gray' : null),
                TextColumn::make('time')->label('Hora')->formatStateUsing(fn (?string $state) => $state ? substr($state, 0, 5) : '—'),
                TextColumn::make('name')->label('Nombre')->searchable()->wrap(),
                TextColumn::make('venue')->label('Lugar')->searchable()->toggleable(),
                TextColumn::make('city')->label('Ciudad')->toggleable(),
                IconColumn::make('tickets_url')->label('Entradas')->boolean()->state(fn ($record) => filled($record->tickets_url)),
                ToggleColumn::make('is_published')->label('Publicado'),
            ])
            ->filters([
                Filter::make('upcoming')
                    ->label('Solo próximos')
                    ->default()
                    ->query(fn (Builder $query) => $query->whereDate('date', '>=', today())),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('Ver')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => route('conciertos.show', $record), shouldOpenInNewTab: true)
                    ->visible(fn ($record) => $record->is_published && ! $record->trashed()),
                ReplicateAction::make()
                    ->label('Duplicar')
                    ->excludeAttributes(['slug'])
                    ->beforeReplicaSaved(fn ($replica) => $replica->slug = null),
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
