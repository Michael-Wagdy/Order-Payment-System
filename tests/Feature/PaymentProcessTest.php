<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentProcessTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_pay_for_pending_order()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        $order = Order::create([
            'user_id' => $user->id,
            'total_amount' => 100,
            'status' => Order::STATUS_PENDING
        ]);
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->postJson("/api/orders/{$order->id}/pay", [
            'payment_method' => 'cash'
        ]);
        $response->assertStatus(403)
                ->assertJsonFragment(['message' => 'Payments can only be processed for orders in confirmed status.']);
    }

    public function test_can_pay_for_confirmed_order_via_cash()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        $order = Order::create([
            'user_id' => $user->id,
            'total_amount' => 500,
            'status' => Order::STATUS_CONFIRMED
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->postJson("/api/orders/{$order->id}/pay", [
            'payment_method' => 'cash'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'gateway' => 'cash',
            'status' => 'successful'
        ]);
    }
}
