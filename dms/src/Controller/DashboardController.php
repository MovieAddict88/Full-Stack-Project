<?php
namespace App\Controller;

use App\Core\{Auth, View, Response};

final class DashboardController
{
    public static function index(\App\Core\Request $request): void
    {
        if (!Auth::check()) {
            Response::redirect('/login');
        }
        View::render('dashboard/index.php', [
            'title' => 'Dashboard',
            'user' => Auth::user(),
        ]);
    }
}
