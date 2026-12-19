<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /** Editable site text from the admin "Ajustes" page. */
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}
