<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdminStats;

class AdminController extends Controller
{
    public function index(): void
    {
        $stats = (new AdminStats())->overview();
        $this->view('pages/admin/dashboard', ['stats' => $stats]);
    }
}
