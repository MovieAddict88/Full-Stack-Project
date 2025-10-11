<?php
namespace App\Middleware;

use App\Core\Session;

final class AuthMiddleware
{
    public static function ensureAuthenticated(): void
    {
        if (!Session::user()) {
            header('Location: /login');
            exit;
        }
    }

    public static function ensureAdmin(): void
    {
        $user = Session::user();
        if (!$user || ($user['role'] ?? null) !== 'admin') {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }
    }
}
