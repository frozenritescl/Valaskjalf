<?php

namespace App\Filament\Tienda\Resources\Posts\Pages;

use App\Filament\Tienda\Resources\Posts\MyPostResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMyPosts extends ListRecords
{
    protected static string $resource = MyPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Nueva publicación'),
        ];
    }
}
