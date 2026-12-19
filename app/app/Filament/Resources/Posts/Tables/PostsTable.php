<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Support\Uploads;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn ($query) => $query->with(['shop', 'reviewer']))
            ->columns([
                ImageColumn::make('image')->label('')->disk(Uploads::DISK)->imageHeight(48),
                TextColumn::make('shop.name')->label('Tienda')->searchable()->sortable(),
                TextColumn::make('body')->label('Texto')->limit(80)->wrap()->searchable(),
                TextColumn::make('status')->label('Estado')->badge(),
                TextColumn::make('created_at')->label('Enviada')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('published_at')->label('Publicada')->dateTime('d/m/Y')->placeholder('—')->sortable()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Estado')->options(PostStatus::class)->default(PostStatus::Pending->value),
                SelectFilter::make('shop_id')->label('Tienda')->relationship('shop', 'name')->searchable(),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Aprobar')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Post $record) => $record->status !== PostStatus::Approved && auth()->user()->can('moderate', Post::class))
                    ->action(function (Post $record): void {
                        $record->approve(auth()->user());
                        Notification::make()->title('Publicación aprobada')->success()->send();
                    }),
                Action::make('reject')
                    ->label('Rechazar')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->visible(fn (Post $record) => $record->status !== PostStatus::Rejected && auth()->user()->can('moderate', Post::class))
                    ->schema([
                        Textarea::make('reason')->label('Motivo')->helperText('La tienda lo va a ver en su panel.')->required()->maxLength(500),
                    ])
                    ->action(function (Post $record, array $data): void {
                        $record->reject(auth()->user(), $data['reason']);
                        Notification::make()->title('Publicación rechazada')->success()->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approveSelected')
                        ->label('Aprobar seleccionadas')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->visible(fn () => auth()->user()->can('moderate', Post::class))
                        ->action(fn (Collection $records) => $records->each->approve(auth()->user())),
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }
}
