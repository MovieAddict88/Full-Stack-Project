<?php
namespace App\Core;

final class View
{
    public static function render(string $template, array $params = []): void
    {
        $templateFile = BASE_PATH . '/views/' . ltrim($template, '/');
        if (!is_file($templateFile)) {
            http_response_code(404);
            echo 'View not found';
            return;
        }
        extract($params, EXTR_SKIP);
        include $templateFile;
    }
}
