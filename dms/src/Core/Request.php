<?php
namespace App\Core;

final class Request
{
    public function method(): string { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'); }
    public function path(): string {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $q = strpos($uri, '?');
        return $q === false ? $uri : substr($uri, 0, $q);
    }
    public function query(string $key = null, mixed $default = null): mixed {
        if ($key === null) return $_GET;
        return $_GET[$key] ?? $default;
    }
    public function input(string $key = null, mixed $default = null): mixed {
        if ($key === null) return $_POST;
        return $_POST[$key] ?? $default;
    }
    public function file(string $key): ?array {
        return $_FILES[$key] ?? null;
    }
    public function csrf(): ?string {
        return $_POST['_csrf'] ?? null;
    }
}
