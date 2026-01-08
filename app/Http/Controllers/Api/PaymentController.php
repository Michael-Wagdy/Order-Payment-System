<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProcessPaymentRequest;
use App\Models\Order;
use App\Repositories\PaymentRepository;
use App\Services\PaymentProvider;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentRepository $paymentRepository,
        protected PaymentProvider $paymentProvider
    ) {
    }

    public function process(ProcessPaymentRequest $request, Order $order)
    {

        // 2. Business Rule: Payments only for confirmed orders
        if ($order->status !== Order::STATUS_CONFIRMED) {
            return response()->json([
                'message' => 'Payments can only be processed for orders in confirmed status.'
            ], 403);
        }

        try {
            // 3. Strategy Pattern: Resolve the gateway
            $gateway = $this->paymentProvider->build($request->payment_method);

            // 4. Process Payment
            $result = $gateway->process($order->total_amount, ['order_id' => $order->id]);

            // 5. Save record in database via Repository
            $payment = $this->paymentRepository->create([
                'order_id'       => $order->id,
                'transaction_id' => $result['transaction_id'],
                'gateway'        => $request->payment_method,
                'amount'         => $order->total_amount,
                'status'         => $result['success'] ? 'successful' : 'failed',
            ]);

            return response()->json([
                'message' => $result['message'],
                'payment' => $payment
            ], 200);

        } catch (\Exception $e) {
            dd($e);
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function index()
    {
        return response()->json($this->paymentRepository->getAll());
    }
}
