<?php
namespace App\Core;

final class View
{
    public static function render(string $template, array $data = [], ?string $layout = 'main')
    {
        extract($data, EXTR_SKIP);
        $flashes = Session::getFlashes();
        $viewFile = __DIR__ . '/../../views/' . $template . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(404);
            echo 'View not found';
            return;
        }
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout !== null) {
            $layoutFile = __DIR__ . '/../../views/layouts/' . $layout . '.php';
            if (file_exists($layoutFile)) {
                require $layoutFile;
                return;
            }
        }
        echo $content;
    }
}
