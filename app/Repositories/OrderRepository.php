<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class OrderRepository
{
    public function getAllForUser(int $userId, ?string $status = null): LengthAwarePaginator
    {
        $query = Order::where('user_id', $userId)->with('items');

        if ($status) {
            $query->where('status', $status);
        }

        return $query->latest()->paginate(10);
    }

    public function create(int $userId, array $data): Order
    {
        return DB::transaction(function () use ($userId, $data) {
            $total = collect($data['items'])->sum(fn ($item) => $item['quantity'] * $item['price']);

            $order = Order::create([
                'user_id' => $userId,
                'total_amount' => $total,
                'status' => Order::STATUS_PENDING,
            ]);

            $order->items()->createMany($data['items']);

            return $order;
        });
    }

    public function update(Order $order, array $data): Order
    {
        return DB::transaction(function () use ($order, $data) {
            if (isset($data['items'])) {
                $order->items()->delete();
                $order->items()->createMany($data['items']);
                $order->total_amount = collect($data['items'])->sum(fn ($i) => $i['quantity'] * $i['price']);
            }

            if (isset($data['status'])) {
                $order->status = $data['status'];
            }

            $order->save();
            return $order;
        });
    }

    public function delete(Order $order): bool
    {
        return $order->delete();
    }
}
