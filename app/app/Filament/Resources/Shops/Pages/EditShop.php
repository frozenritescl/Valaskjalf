<?php

namespace App\Filament\Resources\Shops\Pages;

use App\Filament\Resources\Shops\ShopResource;
use App\Actions\InviteShopOwner;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditShop extends EditRecord
{
    protected static string $resource = ShopResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('invite')
                ->label('Reenviar invitación')
                ->icon('heroicon-o-envelope')
                ->color('gray')
                ->requiresConfirmation()
                ->modalDescription(fn () => 'Le llega a '.$this->record->loadMissing('user')->user?->email.' un link nuevo para crear su contraseña (dura 3 días).')
                ->visible(fn () => $this->record->user_id !== null)
                ->action(function (): void {
                    app(InviteShopOwner::class)->handle($this->record->load('user'));
                    Notification::make()->title('Invitación enviada')->success()->send();
                }),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
