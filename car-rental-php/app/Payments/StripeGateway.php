<?php
namespace App\Payments;

class StripeGateway implements PaymentGateway
{
    public function createPayment(string $reference, float $amount, string $part): array
    {
        return [
            'redirect_url' => '/payment/simulated?gateway=stripe&ref=' . urlencode($reference) . '&amount=' . $amount . '&part=' . $part,
        ];
    }
}
