<?php
namespace App\Core;

final class Config
{
    public static function load(string $file): array
    {
        if (!is_file($file)) {
            return [];
        }
        /** @noinspection PhpIncludeInspection */
        $config = require $file;
        return is_array($config) ? $config : [];
    }
}
