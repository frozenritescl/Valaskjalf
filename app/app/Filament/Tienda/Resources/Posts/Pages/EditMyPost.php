<?php

namespace App\Filament\Tienda\Resources\Posts\Pages;

use App\Enums\PostStatus;
use App\Filament\Tienda\Resources\Posts\MyPostResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMyPost extends EditRecord
{
    protected static string $resource = MyPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /** Editing a rejected post sends it back to the review queue. */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data = ['body' => $data['body'], 'image' => $data['image'] ?? null];

        if ($this->record->status === PostStatus::Rejected) {
            $data['status'] = PostStatus::Pending;
            $data['rejection_reason'] = null;
        }

        return $data;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return $this->record->status === PostStatus::Pending ? 'Guardada y enviada a revisión' : 'Guardada';
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
