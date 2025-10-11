<?php
namespace App\Config;

use PDO;

class Config
{
    public static array $env = [];
    private static ?PDO $pdo = null;
}

// Initialize env from global $ENV
if (isset($ENV) && is_array($ENV)) {
    \App\Config\Config::$env = $ENV;
}

function db(): PDO
{
    if (\App\Config\Config::$pdo instanceof PDO) {
        return \App\Config\Config::$pdo;
    }
    $e = \App\Config\Config::$env;
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $e['DB_HOST'], $e['DB_PORT'], $e['DB_NAME']);
    $pdo = new PDO($dsn, $e['DB_USER'], $e['DB_PASS'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    \App\Config\Config::$pdo = $pdo;
    return $pdo;
}
