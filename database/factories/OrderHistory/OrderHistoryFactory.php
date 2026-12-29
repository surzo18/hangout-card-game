<?php

namespace Database\Factories\OrderHistory;

use App\Models\OrderHistory\OrderHistory;
use App\Support\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<OrderHistory>
 */
class OrderHistoryFactory extends Factory
{
    protected $model = OrderHistory::class;

    public function definition(): array
    {
        return [
            OrderHistory::ID => (string) Str::ulid(),
            OrderHistory::ORDER_ID => null,
            OrderHistory::USER_ID => null,
            OrderHistory::STATUS => $this->faker->randomElement(OrderStatus::cases())->value,
            OrderHistory::STATUS_CHANGED_AT => $this->faker->dateTimeBetween('-14 days'),
            OrderHistory::NOTE => $this->faker->optional()->sentence(),
        ];
    }
}
