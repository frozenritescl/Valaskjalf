<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Enums\PostStatus;
use App\Filament\Resources\Posts\PostResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    /** Changing the status by hand records who reviewed it, same as the table actions. */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $new = $data['status'] instanceof PostStatus ? $data['status'] : PostStatus::from($data['status']);

        if ($new !== $this->record->status) {
            $data['reviewed_by'] = auth()->id();
            $data['reviewed_at'] = now();

            if ($new === PostStatus::Approved) {
                $data['published_at'] = $this->record->published_at ?? now();
                $data['rejection_reason'] = null;
            }
        }

        return $data;
    }
}
