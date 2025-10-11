<?php
namespace App\Payments;

interface PaymentGateway
{
    public function createPayment(string $reference, float $amount, string $part): array;
}
