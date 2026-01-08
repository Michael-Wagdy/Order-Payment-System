<?php

return [
    'methods' => [
        'paypal' => \App\Services\Payments\PaypalGateway::class,
        'credit_card' => \App\Services\Payments\CreditCardGateway::class,
        'cash' => \App\Services\Payments\CashGateway::class,
    ],
];
