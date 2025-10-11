<?php
namespace App\Models;

class AdminStats extends BaseModel
{
    public function overview(): array
    {
        $totals = [
            'cars' => (int)$this->pdo->query('SELECT COUNT(*) AS c FROM cars')->fetch()['c'],
            'bookings' => (int)$this->pdo->query('SELECT COUNT(*) AS c FROM bookings')->fetch()['c'],
            'pending_bookings' => (int)$this->pdo->query("SELECT COUNT(*) AS c FROM bookings WHERE status='pending'")->fetch()['c'],
            'deposit_paid' => (int)$this->pdo->query("SELECT COUNT(*) AS c FROM bookings WHERE status='deposit_paid'")->fetch()['c'],
            'fully_paid' => (int)$this->pdo->query("SELECT COUNT(*) AS c FROM bookings WHERE status='paid'")->fetch()['c'],
            'revenue_paid' => (float)$this->pdo->query("SELECT IFNULL(SUM(amount),0) AS s FROM payments WHERE status='paid'")->fetch()['s'],
        ];
        return $totals;
    }
}
