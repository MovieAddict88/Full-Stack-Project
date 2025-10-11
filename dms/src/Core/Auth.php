<?php
namespace App\Core;

final class Auth
{
    private const SESSION_USER_KEY = 'auth_user';

    public static function check(): bool
    {
        return (bool) Session::get(self::SESSION_USER_KEY);
    }

    public static function user(): ?array
    {
        $user = Session::get(self::SESSION_USER_KEY);
        return is_array($user) ? $user : null;
    }

    public static function login(array $user): void
    {
        Session::set(self::SESSION_USER_KEY, [
            'id' => $user['id'],
            'email' => $user['email'],
            'name' => $user['name'] ?? '',
            'role' => $user['role'] ?? 'user',
        ]);
    }

    public static function logout(): void
    {
        Session::set(self::SESSION_USER_KEY, null);
    }

    public static function requireRole(string|array $roles): void
    {
        $user = self::user();
        $roles = (array) $roles;
        if (!$user || !in_array($user['role'] ?? 'user', $roles, true)) {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }
    }
}
