<?php
namespace App\Core;

class View
{
    public function render(string $template, array $data = []): void
    {
        $templatePath = __DIR__ . '/../Views/' . $template . '.php';
        if (!file_exists($templatePath)) {
            http_response_code(500);
            echo 'View not found: ' . htmlspecialchars($template);
            return;
        }
        extract($data);
        include __DIR__ . '/../Views/layouts/main.php';
    }
}
