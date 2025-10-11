<?php
declare(strict_types=1);

if (!defined('BASE_PATH')) {
    define('BASE_PATH', realpath(__DIR__ . '/..'));
}

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = BASE_PATH . '/src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Load environment
require_once BASE_PATH . '/src/Core/Env.php';
App\\Core\\Env::load(BASE_PATH . '/.env');

// Load config
require_once BASE_PATH . '/src/Core/Config.php';
$config = App\\Core\\Config::load(BASE_PATH . '/config/config.php');

// Timezone
if (!empty($config['app']['timezone'])) {
    date_default_timezone_set($config['app']['timezone']);
}

// Error reporting
$debug = !empty($config['app']['debug']);
ini_set('display_errors', $debug ? '1' : '0');
error_reporting($debug ? E_ALL : E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);

// Start session
require_once BASE_PATH . '/src/Core/Session.php';
App\\Core\\Session::start();

// Utilities available after bootstrap
require_once BASE_PATH . '/src/Core/Database.php';
require_once BASE_PATH . '/src/Core/View.php';
require_once BASE_PATH . '/src/Core/Request.php';
require_once BASE_PATH . '/src/Core/Response.php';
require_once BASE_PATH . '/src/Core/Security.php';
require_once BASE_PATH . '/src/Core/Auth.php';
require_once BASE_PATH . '/src/Core/Router.php';
