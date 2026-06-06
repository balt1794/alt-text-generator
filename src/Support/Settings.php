<?php

namespace Balt1794\AltTextGenerator\Support;

use Statamic\Facades\Addon;

class Settings
{
    public static function get(string $key, mixed $default = null): mixed
    {
        $addon = Addon::get('balt1794/alt-text-generator');

        if ($addon) {
            $value = $addon->setting($key);

            if ($value !== null && $value !== '') {
                return $value;
            }
        }

        return config("alt-text-generator.{$key}", $default);
    }
}
