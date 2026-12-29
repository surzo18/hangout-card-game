<?php

namespace Database\Seeders\Order;

use App\Models\Order\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Default generic orders (PENDING)
        Order::factory()->count(10)->create();

        // Orders with specific statuses
        Order::factory()->count(2)->created()->create();
        Order::factory()->count(2)->awaitingPayment()->create();
        Order::factory()->count(2)->processing()->create();
        Order::factory()->count(2)->shipped()->create();
        Order::factory()->count(2)->completed()->create();
        Order::factory()->count(1)->onHold()->create();
        Order::factory()->count(1)->cancelled()->create();
        Order::factory()->count(1)->failed()->create();
        Order::factory()->count(1)->refunded()->create();
        Order::factory()->count(1)->returned()->create();
        Order::factory()->count(1)->disputed()->create();
        Order::factory()->count(1)->draft()->create();
        Order::factory()->count(1)->expired()->create();
        Order::factory()->count(1)->delayed()->create();
        Order::factory()->count(1)->preordered()->create();

        // Delivery types
        Order::factory()->count(2)->homeDelivery()->create();
        Order::factory()->count(2)->zboxPickup()->create();
    }
}
