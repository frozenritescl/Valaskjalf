<?php

namespace App\Models;

use App\Support\SettingDefaults;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value'])]
class Setting extends Model
{
    private const CACHE_KEY = 'settings.all';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /** @return array<string, string|null> */
    public static function allCached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->pluck('value', 'key')->all());
    }

    /**
     * A key saved in the admin wins, even when saved empty (empty means "hide it").
     * A key never saved falls back to SettingDefaults, then to $default.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $all = static::allCached();
        $value = array_key_exists($key, $all) ? $all[$key] : (SettingDefaults::ALL[$key] ?? null);

        return filled($value) ? $value : $default;
    }

    public static function enabled(string $key): bool
    {
        return static::get($key, '1') !== '0';
    }

    /** @param array<string, string|null> $values */
    public static function putMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
