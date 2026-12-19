<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Role: string implements HasLabel
{
    case SuperAdmin = 'super_admin';
    case Editor = 'editor';
    case Moderator = 'moderator';
    case Shop = 'shop';

    public function getLabel(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super admin',
            self::Editor => 'Editor',
            self::Moderator => 'Moderador',
            self::Shop => 'Tienda',
        };
    }

    public function isStaff(): bool
    {
        return $this !== self::Shop;
    }

    /** @return array<int, self> */
    public static function staff(): array
    {
        return [self::SuperAdmin, self::Editor, self::Moderator];
    }
}
