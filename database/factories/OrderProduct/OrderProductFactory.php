<?php

namespace Database\Factories\OrderProduct;

use App\Models\OrderProduct\OrderProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderProduct>
 */
class OrderProductFactory extends Factory
{
    protected $model = OrderProduct::class;

    public function definition(): array
    {
        return [
            // Must be provided externally to reference real orders and products
            OrderProduct::ORDER_ID => null,
            OrderProduct::PRODUCT_ID => null,

            OrderProduct::QUANTITY => $this->faker->numberBetween(1, 5),
            OrderProduct::PRICE => $this->faker->randomFloat(2, 10, 100),
        ];
    }

}
