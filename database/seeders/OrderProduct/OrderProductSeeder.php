<?php

namespace Database\Seeders\OrderProduct;

use App\Models\Order\Order;
use App\Models\OrderProduct\OrderProduct;
use App\Models\Product\Product;
use Illuminate\Database\Seeder;

class OrderProductSeeder extends Seeder
{
    /**
     * Seed the order_product pivot table with real references.
     */
    public function run(): void
    {
        $orders = Order::all();
        $products = Product::all();

        if ($orders->isEmpty() || $products->isEmpty()) {
            $this->command->warn('No orders or products found. Skipping order_product seeding.');
            return;
        }

        foreach ($orders as $order) {
            $assignedProducts = $products->shuffle()->take(rand(1, 3));

            foreach ($assignedProducts as $product) {
                OrderProduct::firstOrCreate(
                    [
                        OrderProduct::ORDER_ID => $order->id,
                        OrderProduct::PRODUCT_ID => $product->id,
                    ],
                    [
                        OrderProduct::QUANTITY => rand(1, 5),
                        OrderProduct::PRICE => $product->price,
                    ]
                );
            }
        }
    }
}
