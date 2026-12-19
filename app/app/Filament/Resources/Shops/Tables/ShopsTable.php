<?php

namespace App\Filament\Resources\Shops\Tables;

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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ShopsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->modifyQueryUsing(fn ($query) => $query->with(['category', 'commune', 'user'])->withCount(['posts as pending_posts_count' => fn ($q) => $q->where('status', 'pending')]))
            ->columns([
                ImageColumn::make('logo')->label('')->disk(Uploads::DISK)->circular()->imageHeight(36),
                TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('category.name')->label('Rubro')->sortable(),
                TextColumn::make('commune.name')->label('Comuna')->sortable(),
                TextColumn::make('user.email')->label('Cuenta')->placeholder('Sin cuenta')->toggleable(),
                TextColumn::make('pending_posts_count')->label('Pendientes')->badge()->color(fn (int $state) => $state > 0 ? 'warning' : 'gray'),
                ToggleColumn::make('is_featured')->label('Destacada'),
                ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->filters([
                SelectFilter::make('category_id')->label('Rubro')->relationship('category', 'name'),
                SelectFilter::make('commune_id')->label('Comuna')->relationship('commune', 'name'),
                TernaryFilter::make('is_featured')->label('Destacada'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('Ver')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => route('tiendas.show', $record), shouldOpenInNewTab: true)
                    ->visible(fn ($record) => $record->is_active && ! $record->trashed()),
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
