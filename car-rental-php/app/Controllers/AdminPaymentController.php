<?php
namespace App\Controllers;

use App\Core\Controller;

class AdminPaymentController extends Controller
{
    public function index(): void
    {
        $pdo = \App\Config\db();
        $rows = $pdo->query('SELECT * FROM payments ORDER BY created_at DESC')->fetchAll();
        $this->view('pages/admin/payments', ['payments' => $rows]);
    }
}
