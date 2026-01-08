<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Set to true if all users can perform this action,
        // or add logic to check if they own the order.
        return true;
    }

    public function rules(): array
    {
        // Get the order ID from the route (e.g., /api/orders/{order})
        $orderId = $this->route('order');

        return [
            'status' => ['sometimes', 'string', Rule::in(Order::getStatuses())],
            'total_amount' => 'sometimes|numeric|min:0',
            'customer_notes' => 'nullable|string|max:1000',
            // Example of unique check that ignores the current order
            'tracking_number' => [
                'sometimes',
                Rule::unique('orders', 'tracking_number')->ignore($orderId)
            ],
        ];
    }
}
