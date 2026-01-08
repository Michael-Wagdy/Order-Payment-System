<?php

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use Exception;

class PaymentProvider
{
    public function build(string $method): PaymentGatewayInterface
    {
        $gateways = config('payment.methods');
        if (!isset($gateways[$method])) {
            throw new Exception("Payment method {$method} not supported.");
        }

        return new $gateways[$method]();
    }

    public static function getSupportedMethods(): array
    {
        return array_keys(config('payment.methods', []));
    }
}
