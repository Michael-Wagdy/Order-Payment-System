<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Repositories\OrderRepository;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderRepository $orderRepository
    ) {
    }

    public function index(Request $request)
    {
        $orders = $this->orderRepository->getAllForUser(
            auth()->id(),
            $request->query('status')
        );
        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request)
    {
        $order = $this->orderRepository->create(auth()->id(), $request->validated());
        return new OrderResource($order->load('items'));
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $updatedOrder = $this->orderRepository->update($order, $request->validated());
        return new OrderResource($updatedOrder->load('items'));
    }

    public function destroy(Order $order)
    {
        if ($order->payments()->exists()) {
            return response()->json(['message' => 'Cannot delete order with payments.'], 403);
        }

        $this->orderRepository->delete($order);
        return response()->json(['message' => 'Order deleted.']);
    }
}
