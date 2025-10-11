<?php
namespace App\Payments;

class GatewayFactory
{
    public static function make(string $method): PaymentGateway
    {
        return match ($method) {
            'paypal' => new PaypalGateway(),
            'stripe' => new StripeGateway(),
            'paymongo' => new PaymongoGateway(),
            'gcash' => new ManualGateway('GCash', 'Send to GCash number: 09xx-xxx-xxxx and upload proof.'),
            'paymaya' => new ManualGateway('PayMaya', 'Send to PayMaya @yourmerchant and upload proof.'),
            'bank' => new ManualGateway('Bank Transfer', 'Transfer to BDO/BPI acct 0000-0000 and upload proof.'),
            default => new ManualGateway('Manual', 'Pay at office or cash-on-pickup and upload proof.'),
        };
    }
}
