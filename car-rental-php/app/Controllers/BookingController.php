<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Car;
use App\Models\Booking;

class BookingController extends Controller
{
    public function create(): void
    {
        $carId = (int)($_GET['car_id'] ?? 0);
        $car = $carId ? (new Car())->find($carId) : null;
        $this->view('pages/booking/create', ['car' => $car]);
    }

    public function store(): void
    {
        $carId = (int)($_POST['car_id'] ?? 0);
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $paymentMethod = trim($_POST['payment_method'] ?? 'manual');

        if (!$carId || !$startDate || !$endDate || !$fullName || !$email) {
            http_response_code(422);
            echo 'Missing required fields';
            return;
        }

        $bookingModel = new Booking();
        $booking = $bookingModel->createBooking($carId, $startDate, $endDate, $fullName, $email, $phone, $paymentMethod);
        if (!$booking) {
            http_response_code(500);
            echo 'Failed to create booking';
            return;
        }

        header('Location: /payment/checkout?reference=' . urlencode($booking['reference']));
        exit;
    }
}
