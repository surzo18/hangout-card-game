<?php

namespace Database\Seeders\OrderHistory;

use App\Models\Order\Order;
use App\Models\OrderHistory\OrderHistory;
use App\Models\User\User;
use Illuminate\Database\Seeder;

class OrderHistorySeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::all();
        $users = User::all();

        if ($orders->isEmpty()) {
            $this->command->warn('No orders available to seed order history.');
            return;
        }

        foreach ($orders as $order) {
            OrderHistory::factory()->count(rand(1, 3))->create([
                OrderHistory::ORDER_ID => $order->id,
                OrderHistory::USER_ID => $users->random()?->id,
            ]);
        }
    }
}
