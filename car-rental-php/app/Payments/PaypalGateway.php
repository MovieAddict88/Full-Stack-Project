<?php
namespace App\Payments;

class PaypalGateway implements PaymentGateway
{
    public function createPayment(string $reference, float $amount, string $part): array
    {
        // Placeholder. Integrate PayPal Checkout SDK for production
        return [
            'redirect_url' => '/payment/simulated?gateway=paypal&ref=' . urlencode($reference) . '&amount=' . $amount . '&part=' . $part,
        ];
    }
}
