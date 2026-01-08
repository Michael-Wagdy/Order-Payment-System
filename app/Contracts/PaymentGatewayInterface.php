<?php

namespace App\Contracts;

interface PaymentGatewayInterface
{
    /**
     * @param float $amount
     * @param array $orderDetails
     * @return array ['success' => bool, 'transaction_id' => string, 'message' => string]
     */
    public function process(float $amount, array $orderDetails): array;
}
