<?php

namespace App\Repositories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Collection;

class PaymentRepository
{
    public function create(array $data): Payment
    {
        return Payment::create($data);
    }

    public function getByOrder(int $orderId) : Collection
    {
        return Payment::where('order_id', $orderId)->get();
    }

    public function getAll() : Collection
    {
        return Payment::with('order')->latest()->paginate(10);
    }
}
