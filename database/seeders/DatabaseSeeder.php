<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $admin =    User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);



        $order = Order::create([
            'user_id' => $user->id,
            'total_amount' => 150.00,
            'status' => 'confirmed',
        ]);

        $order->items()->createMany([
            ['product_name' => 'Laptop Sleeve', 'quantity' => 1, 'price' => 50.00],
            ['product_name' => 'Wireless Mouse', 'quantity' => 2, 'price' => 50.00],
        ]);
    }
}
