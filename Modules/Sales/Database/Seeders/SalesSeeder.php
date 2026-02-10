<?php

namespace Modules\Sales\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Sales\Models\Order;
use Modules\Sales\Models\OrderItem;
use Modules\Sales\Models\Transaction;

class SalesSeeder extends Seeder
{
    public function run(): void
    {
        // Create 20 random orders
        Order::factory(20)->create()->each(function ($order) {
            // Add items to the order
            $order->items()->saveMany(OrderItem::factory(rand(1, 5))->make());

            // Create a transaction for the order
            Transaction::factory()->create([
                'order_id' => $order->id,
                'amount' => $order->grand_total,
                'status' => $order->payment_status == 'paid' ? 'paid' : 'pending',
            ]);
        });
    }
}
