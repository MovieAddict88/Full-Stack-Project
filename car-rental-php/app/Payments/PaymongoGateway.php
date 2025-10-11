<?php
namespace App\Payments;

class PaymongoGateway implements PaymentGateway
{
    public function createPayment(string $reference, float $amount, string $part): array
    {
        return [
            'redirect_url' => '/payment/simulated?gateway=paymongo&ref=' . urlencode($reference) . '&amount=' . $amount . '&part=' . $part,
        ];
    }
}
