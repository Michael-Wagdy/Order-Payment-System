<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Exception;

class OrderService
{
    public function processOrderPayment(Order $order, string $method)
    {
        // Business Rule: Only confirmed orders can be processed
        // (Or based on your requirements, maybe only pending ones can be paid)
        if ($order->status !== Order::STATUS_CONFIRMED) {
            throw new Exception("Payments can only be processed for confirmed orders.");
        }

        $provider = (new PaymentProvider())->build($method);
        $result = $provider->process($order->total_amount, ['id' => $order->id]);

        if ($result['success']) {
            Payment::create([
                'order_id' => $order->id,
                'transaction_id' => $result['transaction_id'],
                'gateway' => $method,
                'amount' => $order->total_amount,
                'status' => Payment::STATUS_SUCCESS,
            ]);

            // Perhaps update order status to 'paid' or 'completed'
            return $result;
        }

        throw new Exception("Payment failed: " . $result['message']);
    }
}
