<?php

namespace App\Filament\Tienda\Resources\Posts\Pages;

use App\Enums\PostStatus;
use App\Filament\Tienda\Resources\Posts\MyPostResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMyPost extends CreateRecord
{
    protected static string $resource = MyPostResource::class;

    protected static bool $canCreateAnother = false;

    /** Owner and status are never taken from the form: always their shop, always pending. */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return [
            'body' => $data['body'],
            'image' => $data['image'] ?? null,
            'shop_id' => auth()->user()->shop()->value('id'),
            'status' => PostStatus::Pending,
        ];
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Enviada a revisión';
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
