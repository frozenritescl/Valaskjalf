<?php

namespace App\Filament\Tienda\Resources\Posts\Schemas;

use App\Enums\PostStatus;
use App\Support\Uploads;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MyPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Callout::make('Necesita cambios')
                    ->description(fn ($record) => 'Motivo: '.$record?->rejection_reason.'. Al guardar, se vuelve a enviar a revisión.')
                    ->danger()
                    ->visible(fn ($record) => $record?->status === PostStatus::Rejected)
                    ->columnSpanFull(),
                Section::make()
                    ->columnSpanFull()
                    ->description('La revisamos y, si está todo bien, sale en el muro de frozenrites.cl y en nuestras historias.')
                    ->schema([
                        Textarea::make('body')->label('Texto')->required()->rows(6)->maxLength(2000),
                        FileUpload::make('image')
                            ->label('Foto')
                            ->image()
                            ->imageEditor()
                            ->disk(Uploads::DISK)
                            ->directory('posts')
                            ->optimized('post')
                            ->visibility('public')
                            ->maxSize(4096),
                    ]),
            ]);
    }
}
