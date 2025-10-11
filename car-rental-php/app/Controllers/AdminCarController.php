<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Car;

class AdminCarController extends Controller
{
    public function index(): void
    {
        $cars = (new Car())->all();
        $this->view('pages/admin/cars', ['cars' => $cars]);
    }

    public function store(): void
    {
        $model = trim($_POST['model'] ?? '');
        $rate = (float)($_POST['rate_per_day'] ?? 0);
        if ($model && $rate > 0) {
            $pdo = \App\Config\db();
            $stmt = $pdo->prepare('INSERT INTO cars (model, rate_per_day, seats, transmission, image_url) VALUES (?,?,?,?,?)');
            $stmt->execute([$model, $rate, (int)($_POST['seats'] ?? 4), $_POST['transmission'] ?? 'AT', $_POST['image_url'] ?? null]);
        }
        header('Location: /admin/cars');
        exit;
    }

    public function update(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $model = trim($_POST['model'] ?? '');
        $rate = (float)($_POST['rate_per_day'] ?? 0);
        $pdo = \App\Config\db();
        $stmt = $pdo->prepare('UPDATE cars SET model=?, rate_per_day=?, seats=?, transmission=?, image_url=?, is_active=? WHERE id=?');
        $stmt->execute([$model, $rate, (int)($_POST['seats'] ?? 4), $_POST['transmission'] ?? 'AT', $_POST['image_url'] ?? null, (int)($_POST['is_active'] ?? 1), $id]);
        header('Location: /admin/cars');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $pdo = \App\Config\db();
        $pdo->prepare('DELETE FROM cars WHERE id=?')->execute([$id]);
        header('Location: /admin/cars');
        exit;
    }
}
