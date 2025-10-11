<?php
namespace App\Core;

class Controller
{
    protected function view(string $template, array $data = []): void
    {
        extract($data);
        $view = new View();
        $view->render($template, $data);
    }
}
