<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;

class PaypalGateway implements PaymentGatewayInterface
{
    public function process(float $amount, array $orderDetails): array
    {
        // Simulate PayPal API Logic
        return [
            'success' => true,
            'transaction_id' => 'PAYPAL-' . uniqid(),
            'message' => 'Payment processed via PayPal.',
        ];
    }
}
