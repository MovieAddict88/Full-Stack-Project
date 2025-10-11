<?php
namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Core\View;
use App\Core\Database;

final class AdminController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::ensureAdmin();
        $pdo = Database::getConnection();
        $users = $pdo->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 50')->fetchAll();
        $this->render('admin/users', ['title' => 'Admin - Users', 'users' => $users]);
    }
}
