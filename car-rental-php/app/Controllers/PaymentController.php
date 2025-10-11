<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Booking;
use App\Payments\PaymentGateway;
use App\Payments\GatewayFactory;

class PaymentController extends Controller
{
    public function checkout(): void
    {
        $reference = $_GET['reference'] ?? '';
        $booking = (new Booking())->findByReference($reference);
        if (!$booking) {
            http_response_code(404);
            echo 'Booking not found';
            return;
        }
        $this->view('pages/payment/checkout', ['booking' => $booking]);
    }

    public function confirm(): void
    {
        $reference = $_POST['reference'] ?? '';
        $part = $_POST['part'] ?? 'deposit'; // deposit|balance
        $method = $_POST['method'] ?? 'manual';

        $bookingModel = new Booking();
        $booking = $bookingModel->findByReference($reference);
        if (!$booking) {
            http_response_code(404);
            echo 'Booking not found';
            return;
        }

        $amount = $part === 'balance' ? (float)$booking['balance_amount'] : (float)$booking['deposit_amount'];

        $gateway = GatewayFactory::make($method);
        $payment = $gateway->createPayment($reference, $amount, $part);

        if ($payment['redirect_url'] ?? false) {
            header('Location: ' . $payment['redirect_url']);
            exit;
        }

        // For manual/bank payments
        $this->view('pages/payment/manual', [
            'booking' => $booking,
            'amount' => $amount,
            'instructions' => $payment['instructions'] ?? 'Please follow payment instructions.',
        ]);
    }

    public function confirmManual(): void
    {
        $reference = $_POST['reference'] ?? '';
        $part = $_POST['part'] ?? 'deposit';
        $booking = (new Booking())->findByReference($reference);
        if (!$booking) {
            http_response_code(404);
            echo 'Booking not found';
            return;
        }

        // accept proof upload (optional)
        $proofPath = null;
        if (!empty($_FILES['proof']['name'])) {
            $filename = 'proof_' . $reference . '_' . time() . '_' . basename($_FILES['proof']['name']);
            $target = __DIR__ . '/../../storage/payment_proofs/' . $filename;
            if (@move_uploaded_file($_FILES['proof']['tmp_name'], $target)) {
                $proofPath = '/storage/payment_proofs/' . $filename;
            }
        }

        // Record pending manual payment entry
        $amount = $part === 'balance' ? (float)$booking['balance_amount'] : (float)$booking['deposit_amount'];
        $this->recordPayment($reference, $part, $amount, 'manual', null, $proofPath, 'pending');
        header('Location: /payment/success?reference=' . urlencode($reference));
        exit;
    }

    public function simulated(): void
    {
        $reference = $_GET['ref'] ?? '';
        $amount = (float)($_GET['amount'] ?? 0);
        $part = $_GET['part'] ?? 'deposit';
        $gateway = $_GET['gateway'] ?? 'gateway';

        $bookingModel = new Booking();
        $booking = $bookingModel->findByReference($reference);
        if (!$booking) {
            http_response_code(404);
            echo 'Booking not found';
            return;
        }

        if ($part === 'deposit') {
            $bookingModel->markDepositPaid($reference, $amount, $gateway, 'SIM-' . time());
        } else {
            $bookingModel->markBalancePaid($reference, $amount, $gateway, 'SIM-' . time());
        }
        header('Location: /payment/success?reference=' . urlencode($reference));
        exit;
    }

    public function success(): void
    {
        $reference = $_GET['reference'] ?? '';
        $booking = (new Booking())->findByReference($reference);
        if (!$booking) {
            http_response_code(404);
            echo 'Booking not found';
            return;
        }
        $this->view('pages/payment/success', ['booking' => $booking]);
    }

    private function recordPayment(string $reference, string $type, float $amount, string $gateway, ?string $transactionId, ?string $proofPath, string $status): void
    {
        $pdo = \App\Config\db();
        $stmt = $pdo->prepare('INSERT INTO payments (booking_reference, type, amount, gateway, transaction_id, status, proof_path) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([$reference, $type, $amount, $gateway, $transactionId, $status, $proofPath]);
    }
}
