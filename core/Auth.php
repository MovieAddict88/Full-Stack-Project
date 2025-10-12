<?php
class Auth
{
    public static function login(string $email, string $password): bool
    {
        $db = Database::getInstance();
        $user = $db->fetch('SELECT * FROM users WHERE email = :email LIMIT 1', ['email' => $email]);
        if (!$user) {
            return false;
        }
        if (($user['status'] ?? '') !== 'active') {
            return false;
        }
        if (!Security::verifyPassword($password, $user['password'])) {
            return false;
        }
        unset($user['password']);
        $_SESSION['user'] = $user;
        return true;
    }

    public static function register(string $name, string $email, string $password): array
    {
        $db = Database::getInstance();
        $exists = $db->fetch('SELECT id FROM users WHERE email = :email', ['email' => $email]);
        if ($exists) {
            return [false, 'Email already registered'];
        }
        $hash = Security::hashPassword($password);
        $db->query('INSERT INTO users (name, email, password, role, status, created_at) VALUES (:name, :email, :password, :role, :status, NOW())', [
            'name' => $name,
            'email' => $email,
            'password' => $hash,
            'role' => 'user',
            'status' => 'active',
        ]);
        return [true, (int)$db->lastInsertId()];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
