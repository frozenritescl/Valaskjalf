<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Enums\PostStatus;
use App\Support\Uploads;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->schema([
                        Select::make('shop_id')->label('Tienda')->relationship('shop', 'name')->required()->searchable()->preload(),
                        Textarea::make('body')->label('Texto')->required()->rows(6)->maxLength(2000),
                        FileUpload::make('image')
                            ->label('Foto')
                            ->image()
                            ->disk(Uploads::DISK)
                            ->directory('posts')
                            ->optimized('post')
                            ->visibility('public')
                            ->maxSize(4096),
                    ]),
                Section::make('Estado')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('status')
                            ->label('Estado')
                            ->options(PostStatus::class)
                            ->default(PostStatus::Approved)
                            ->required()
                            ->helperText('Las publicaciones creadas acá por el equipo pueden salir aprobadas directo.'),
                        Text::make(fn ($record) => $record?->reviewed_by ? 'Revisada por '.$record->loadMissing('reviewer')->reviewer?->name.' el '.$record->reviewed_at?->format('d/m/Y H:i') : null)
                            ->visible(fn ($record) => (bool) $record?->reviewed_by),
                        Text::make(fn ($record) => $record?->rejection_reason ? 'Motivo del rechazo: '.$record->rejection_reason : null)
                            ->visible(fn ($record) => filled($record?->rejection_reason)),
                    ]),
            ]);
    }
}
