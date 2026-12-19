<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Enums\PostStatus;
use App\Filament\Resources\Posts\PostResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;

    /** Staff-created posts are reviewed by whoever creates them. */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (($data['status'] ?? null) === PostStatus::Approved->value || ($data['status'] ?? null) === PostStatus::Approved) {
            $data['reviewed_by'] = auth()->id();
            $data['reviewed_at'] = now();
            $data['published_at'] = now();
        }

        return $data;
    }
}
