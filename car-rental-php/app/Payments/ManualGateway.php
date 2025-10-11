<?php
namespace App\Payments;

class ManualGateway implements PaymentGateway
{
    public function __construct(private string $name, private string $instructions)
    {
    }

    public function createPayment(string $reference, float $amount, string $part): array
    {
        return [
            'status' => 'pending_manual',
            'instructions' => $this->instructions,
        ];
    }
}
