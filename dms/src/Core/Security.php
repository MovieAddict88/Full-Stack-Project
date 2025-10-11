<?php
namespace App\Core;

final class Security
{
    public static function generateCsrfToken(): string
    {
        $existing = Session::get('_csrf');
        if (is_string($existing) && $existing !== '') {
            return $existing;
        }
        $token = bin2hex(random_bytes(32));
        Session::set('_csrf', $token);
        return $token;
    }

    public static function validateCsrfToken(?string $token): bool
    {
        $stored = Session::get('_csrf');
        return is_string($token) && is_string($stored) && hash_equals($stored, $token);
    }

    public static function sanitizeFilename(string $name): string
    {
        $name = preg_replace('/[^A-Za-z0-9_.-]/', '_', $name);
        return trim((string)$name, '_');
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
}
