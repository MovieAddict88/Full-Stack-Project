<?php
namespace App\Models;

use DateTime;
use Exception;

class Booking extends BaseModel
{
    public function createBooking(int $carId, string $startDate, string $endDate, string $fullName, string $email, string $phone, string $paymentMethod): ?array
    {
        $carStmt = $this->pdo->prepare('SELECT * FROM cars WHERE id = ? AND is_active = 1');
        $carStmt->execute([$carId]);
        $car = $carStmt->fetch();
        if (!$car) {
            return null;
        }

        $days = $this->calculateDays($startDate, $endDate);
        if ($days <= 0) {
            return null;
        }

        $ratePerDay = (float)$car['rate_per_day'];
        $totalAmount = $days * $ratePerDay;
        $depositAmount = round($totalAmount * 0.2, 2); // 20% downpayment
        $balanceAmount = round($totalAmount - $depositAmount, 2);

        $reference = 'BK' . date('YmdHis') . rand(1000, 9999);

        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare('INSERT INTO bookings (reference, car_id, start_date, end_date, full_name, email, phone, total_amount, deposit_amount, balance_amount, status, payment_method) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([
                $reference,
                $carId,
                $startDate,
                $endDate,
                $fullName,
                $email,
                $phone,
                $totalAmount,
                $depositAmount,
                $balanceAmount,
                'pending',
                $paymentMethod,
            ]);
            $bookingId = (int)$this->pdo->lastInsertId();

            $this->pdo->commit();
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return null;
        }

        return [
            'id' => $bookingId,
            'reference' => $reference,
            'total_amount' => $totalAmount,
            'deposit_amount' => $depositAmount,
            'balance_amount' => $balanceAmount,
        ];
    }

    private function calculateDays(string $start, string $end): int
    {
        $s = new DateTime($start);
        $e = new DateTime($end);
        return (int)$e->diff($s)->format('%a');
    }

    public function findByReference(string $reference): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM bookings WHERE reference = ?');
        $stmt->execute([$reference]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function markDepositPaid(string $reference, float $amount, string $gateway, string $txnId): bool
    {
        $stmt = $this->pdo->prepare('UPDATE bookings SET status = "deposit_paid" WHERE reference = ?');
        $ok1 = $stmt->execute([$reference]);
        $stmt2 = $this->pdo->prepare('INSERT INTO payments (booking_reference, type, amount, gateway, transaction_id, status) VALUES (?,?,?,?,?,?)');
        $ok2 = $stmt2->execute([$reference, 'deposit', $amount, $gateway, $txnId, 'paid']);
        return $ok1 && $ok2;
    }

    public function markBalancePaid(string $reference, float $amount, string $gateway, string $txnId): bool
    {
        $stmt = $this->pdo->prepare('UPDATE bookings SET status = "paid" WHERE reference = ?');
        $ok1 = $stmt->execute([$reference]);
        $stmt2 = $this->pdo->prepare('INSERT INTO payments (booking_reference, type, amount, gateway, transaction_id, status) VALUES (?,?,?,?,?,?)');
        $ok2 = $stmt2->execute([$reference, 'balance', $amount, $gateway, $txnId, 'paid']);
        return $ok1 && $ok2;
    }
}
