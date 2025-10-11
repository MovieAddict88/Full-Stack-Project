<?php
namespace App\Controller;

use App\Core\{Auth, Config, Database, Request, Response, Security, Session, View};
use PDO;

final class AuthController
{
    public static function showLogin(\App\Core\Request $request): void
    {
        View::render('auth/login.php', [
            'title' => 'Sign in',
        ]);
    }

    public static function login(Request $request): void
    {
        if (!Security::validateCsrfToken($request->csrf())) {
            Session::flash('error', 'Invalid CSRF token.');
            Response::redirect('/login');
        }

        $email = trim((string)$request->input('email'));
        $password = (string)$request->input('password');

        $config = Config::load(BASE_PATH . '/config/config.php');
        $pdo = Database::getConnection($config);
        $stmt = $pdo->prepare('SELECT id, email, name, password_hash, role FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !Security::verifyPassword($password, $user['password_hash'])) {
            Session::flash('error', 'Invalid credentials.');
            Response::redirect('/login');
        }

        Auth::login($user);
        // Audit successful login
        try {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $stmt = $pdo->prepare('INSERT INTO audit_log (user_id, action, entity, entity_id, meta) VALUES (:user_id, :action, :entity, :entity_id, :meta)');
            $stmt->execute([
                ':user_id' => $user['id'],
                ':action' => 'login',
                ':entity' => 'user',
                ':entity_id' => $user['id'],
                ':meta' => json_encode(['ip' => $ip, 'ua' => $ua]),
            ]);
        } catch (\Throwable $e) {
            // ignore audit failures
        }
        Response::redirect('/dashboard');
    }

    public static function logout(\App\Core\Request $request): void
    {
        if (!Security::validateCsrfToken($_POST['_csrf'] ?? null)) {
            Response::redirect('/');
        }
        Session::destroy();
        Response::redirect('/login');
    }
}
