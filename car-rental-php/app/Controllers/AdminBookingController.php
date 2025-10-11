<?php
namespace App\Controllers;

use App\Core\Controller;

class AdminBookingController extends Controller
{
    public function index(): void
    {
        $pdo = \App\Config\db();
        $rows = $pdo->query('SELECT * FROM bookings ORDER BY created_at DESC')->fetchAll();
        $this->view('pages/admin/bookings', ['bookings' => $rows]);
    }

    public function updateStatus(): void
    {
        $reference = $_POST['reference'] ?? '';
        $status = $_POST['status'] ?? 'pending';
        $pdo = \App\Config\db();
        $stmt = $pdo->prepare('UPDATE bookings SET status=? WHERE reference=?');
        $stmt->execute([$status, $reference]);
        header('Location: /admin/bookings');
        exit;
    }
}
