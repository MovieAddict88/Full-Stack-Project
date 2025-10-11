<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Car;

class CarController extends Controller
{
    public function index(): void
    {
        $cars = (new Car())->all();
        $this->view('pages/cars/index', ['cars' => $cars]);
    }

    public function view(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $car = (new Car())->find($id);
        if (!$car) {
            http_response_code(404);
            echo 'Car not found';
            return;
        }
        $this->view('pages/cars/view', ['car' => $car]);
    }
}
