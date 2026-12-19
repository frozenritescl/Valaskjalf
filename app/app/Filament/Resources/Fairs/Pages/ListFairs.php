<?php

namespace App\Filament\Resources\Fairs\Pages;

use App\Filament\Resources\Fairs\FairResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFairs extends ListRecords
{
    protected static string $resource = FairResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
