<?php
namespace App\Controllers;

use App\Core\View;
use App\Core\Session;

abstract class BaseController
{
    protected function render(string $template, array $data = [], ?string $layout = 'main')
    {
        View::render($template, $data, $layout);
    }

    protected function requireAuth(?string $role = null): void
    {
        $user = Session::user();
        if (!$user) {
            header('Location: /login');
            exit;
        }
        if ($role && ($user['role'] ?? null) !== $role) {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }
    }
}
