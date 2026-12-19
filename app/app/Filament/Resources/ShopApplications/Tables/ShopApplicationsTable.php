<?php

namespace App\Filament\Resources\ShopApplications\Tables;

use App\Enums\ApplicationStatus;
use App\Filament\Resources\ShopApplications\Actions\ApproveApplicationAction;
use App\Models\ShopApplication;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ShopApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Recibida')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('shop_name')->label('Tienda')->searchable()->weight('bold'),
                TextColumn::make('contact_name')->label('Nombre')->searchable(),
                TextColumn::make('email')->label('Correo')->searchable()->copyable(),
                TextColumn::make('category')->label('Rubro'),
                TextColumn::make('commune')->label('Comuna'),
                TextColumn::make('status')->label('Estado')->badge(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Estado')->options(ApplicationStatus::class),
            ])
            ->recordActions([
                Action::make('reply')
                    ->label('Responder')
                    ->icon('heroicon-o-envelope')
                    ->url(fn (ShopApplication $record) => 'mailto:'.$record->email.'?subject='.rawurlencode('Frozen Rites: '.$record->shop_name)),
                ApproveApplicationAction::make(),
                EditAction::make()->label('Revisar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
