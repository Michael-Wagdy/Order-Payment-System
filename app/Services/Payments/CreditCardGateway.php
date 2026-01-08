<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;

class CreditCardGateway implements PaymentGatewayInterface
{
    public function process(float $amount, array $orderDetails): array
    {
        // Simulate Credit Card API Logic
        return [
            'success' => true,
            'transaction_id' => 'CC-' . uniqid(),
            'message' => 'Payment processed via Credit Card.',
        ];
    }
}
