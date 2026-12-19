<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Support\SettingDefaults;
use Illuminate\Database\Seeder;

/** Site texts taken from the approved mockup. Only missing keys are inserted, edits made in the admin are kept. */
class SettingSeeder extends Seeder
{
    public const DEFAULTS = SettingDefaults::ALL;

    public function run(): void
    {
        foreach (self::DEFAULTS as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
