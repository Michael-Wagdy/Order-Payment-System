<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;

class CashGateway implements PaymentGatewayInterface
{
    public function process(float $amount, array $orderDetails): array
    {
        // Cash is usually instant or handled manually
        return [
            'success' => true,
            'transaction_id' => 'CASH-' . strtoupper(uniqid()),
            'message' => 'Order marked as paid via Cash.',
        ];
    }
}
