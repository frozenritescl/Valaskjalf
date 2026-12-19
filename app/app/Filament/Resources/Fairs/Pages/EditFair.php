<?php

namespace App\Filament\Resources\Fairs\Pages;

use App\Filament\Resources\Fairs\FairResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditFair extends EditRecord
{
    protected static string $resource = FairResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
