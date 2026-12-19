<?php

namespace App\Filament\Resources\ShopApplications\Pages;

use App\Filament\Resources\ShopApplications\Actions\ApproveApplicationAction;
use App\Filament\Resources\ShopApplications\ShopApplicationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditShopApplication extends EditRecord
{
    protected static string $resource = ShopApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ApproveApplicationAction::make(),
            DeleteAction::make(),
        ];
    }
}
