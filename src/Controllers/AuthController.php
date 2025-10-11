<?php
namespace App\Controllers;

use App\Core\Database;
use App\Core\Security;
use App\Core\Session;

final class AuthController extends BaseController
{
    public function login(): void
    {
        if (!Security::verifyCsrf($_POST['_csrf'] ?? null)) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            Session::flash('danger', 'Email and password are required.');
            header('Location: /login');
            return;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            Session::flash('danger', 'Invalid credentials.');
            header('Location: /login');
            return;
        }

        Session::login([
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ]);

        header('Location: /');
    }
}
