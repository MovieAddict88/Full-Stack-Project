<?php
declare(strict_types=1);

define('BASE_PATH', realpath(__DIR__ . '/..'));
require BASE_PATH . '/src/bootstrap.php';

use App\Core\{Router, Request, View, Response, Security};
use App\Controller\AuthController;
use App\Controller\DashboardController;
use App\Controller\DocumentController;
use App\Controller\AdminController;

$router = new Router();

$router->get('/', function (Request $request) {
    if (\App\Core\Auth::check()) {
        Response::redirect('/dashboard');
    } else {
        Response::redirect('/login');
    }
});

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/documents', [DocumentController::class, 'index']);
$router->post('/documents/upload', [DocumentController::class, 'upload']);
$router->get('/documents/download', [DocumentController::class, 'download']);

$router->get('/admin/users', [AdminController::class, 'users']);
$router->get('/admin/audit', [AdminController::class, 'audit']);
$router->post('/admin/users/create', [AdminController::class, 'createUser']);
$router->post('/admin/users/update', [AdminController::class, 'updateUser']);
$router->post('/admin/users/delete', [AdminController::class, 'deleteUser']);

$request = new Request();
$router->dispatch($request);
