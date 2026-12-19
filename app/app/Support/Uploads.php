<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/** Public uploads live in public/uploads so shared hosting needs no storage:link. */
class Uploads
{
    public const DISK = 'uploads';

    public static function url(?string $path): ?string
    {
        return filled($path) ? Storage::disk(self::DISK)->url($path) : null;
    }
}
