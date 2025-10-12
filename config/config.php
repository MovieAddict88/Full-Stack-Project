<?php
// Car Rental Management System (CRMS) - Configuration
// Load environment variables if available

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('CRMSSESSID');
    session_start();
}

// App
define('APP_NAME', 'Car Rental Management System');
define('APP_ENV', getenv('APP_ENV') ?: 'development');

// Allow local configuration overrides without editing this file
$localConfig = __DIR__ . '/config.local.php';
if (file_exists($localConfig)) {
    require_once $localConfig; // may define DB_* and BASE_URL
}

// Base URL autodetect (can be overridden via BASE_URL env or config.local.php)
$baseUrl = defined('BASE_URL') ? BASE_URL : getenv('BASE_URL');
if (!$baseUrl) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/');
    // Trim trailing /public, /admin, or /user to get project root
    $scriptDir = preg_replace('#/(public|admin|user)$#', '', $scriptDir);
    $baseUrl = $scheme . '://' . $host . ($scriptDir ?: '');
}
$baseUrl = rtrim($baseUrl, '/') . '/';
if (!defined('BASE_URL')) {
    define('BASE_URL', $baseUrl);
}

// Database
if (!defined('DB_HOST')) define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
if (!defined('DB_NAME')) define('DB_NAME', getenv('DB_NAME') ?: 'crms');
if (!defined('DB_USER')) define('DB_USER', getenv('DB_USER') ?: 'root');
if (!defined('DB_PASS')) define('DB_PASS', getenv('DB_PASS') ?: '');

// Email (optional, can be overridden via settings table)
define('MAIL_FROM', getenv('MAIL_FROM') ?: 'no-reply@crms.local');

date_default_timezone_set(getenv('TZ') ?: 'UTC');

if (APP_ENV === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
}

// Autoloader for core classes
spl_autoload_register(function ($class) {
    $prefixes = [__DIR__ . '/../core/' . $class . '.php'];
    foreach ($prefixes as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/../core/Helpers.php';
require_once __DIR__ . '/../core/Security.php';
