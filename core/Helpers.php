<?php
class Helpers
{
    public static function redirect(string $path): never
    {
        $url = self::url($path);
        header('Location: ' . $url);
        exit;
    }

    public static function url(string $path = ''): string
    {
        $path = ltrim($path, '/');
        return rtrim(BASE_URL, '/') . '/' . $path;
    }

    public static function asset(string $path): string
    {
        return self::url('assets/' . ltrim($path, '/'));
    }

    public static function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function sanitize(string $value): string
    {
        return trim(filter_var($value, FILTER_SANITIZE_STRING));
    }

    public static function money(float $amount): string
    {
        return '$' . number_format($amount, 2);
    }

    public static function daysBetween(string $startDate, string $endDate): int
    {
        $start = new DateTime($startDate);
        $end = new DateTime($endDate);
        $diff = $start->diff($end);
        return max(0, (int)$diff->format('%a'));
    }

    public static function currentUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'admin';
    }

    public static function requireLogin(): void
    {
        if (!isset($_SESSION['user'])) {
            $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI'] ?? self::url();
            self::redirect('public/login.php');
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }
    }

    public static function csrfField(): string
    {
        $token = Security::generateCsrfToken();
        return '<input type="hidden" name="csrf_token" value="' . self::e($token) . '">';
    }

    public static function validateCsrfOrAbort(?string $token): void
    {
        if (!Security::validateCsrfToken($token)) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            exit;
        }
    }

    public static function sendEmail(string $to, string $subject, string $body): void
    {
        // Best-effort: try native mail; fallback to log file
        $headers = 'From: ' . MAIL_FROM . "\r\nContent-Type: text/plain; charset=UTF-8";
        $sent = @mail($to, $subject, $body, $headers);
        if (!$sent) {
            $logDir = __DIR__ . '/../assets/logs';
            if (!is_dir($logDir)) {
                @mkdir($logDir, 0775, true);
            }
            @file_put_contents($logDir . '/mail.log', date('c') . " | To: $to | $subject\n$body\n\n", FILE_APPEND);
        }
    }
}
