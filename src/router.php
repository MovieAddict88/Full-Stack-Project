<?php
use App\Core\View;
use App\Core\Session;

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$routes = [
    'GET' => [
        '/' => fn() => View::render('dashboard/index', ['title' => 'Dashboard']),
        '/login' => fn() => View::render('auth/login', ['title' => 'Sign in'], 'auth'),
        '/logout' => function () {
            Session::logout();
            header('Location: /login');
        },
        '/documents' => fn() => View::render('documents/index', ['title' => 'Documents']),
        '/admin' => fn() => View::render('admin/index', ['title' => 'Admin']),
    ],
    'POST' => [
        '/login' => [App\Controllers\AuthController::class, 'login'],
        '/documents/upload' => [App\Controllers\DocumentController::class, 'upload'],
    ],
];

$handler = $routes[$method][$path] ?? null;
if ($handler === null) {
    http_response_code(404);
    echo 'Not Found';
    return;
}

if (is_callable($handler)) {
    $handler();
    return;
}

if (is_array($handler)) {
    [$class, $action] = $handler;
    (new $class())->{$action}();
    return;
}
