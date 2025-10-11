<?php
namespace App\Core;

final class Config
{
    private static ?array $config = null;

    public static function get(string $key, $default = null)
    {
        if (self::$config === null) {
            $app = require __DIR__ . '/../../config/app.php';
            $db = require __DIR__ . '/../../config/db.php';
            self::$config = [
                'app' => $app,
                'db'  => $db,
            ];
        }

        $segments = explode('.', $key);
        $value = self::$config;
        foreach ($segments as $segment) {
            if (is_array($value) && array_key_exists($segment, $value)) {
                $value = $value[$segment];
            } else {
                return $default;
            }
        }
        return $value;
    }
}
