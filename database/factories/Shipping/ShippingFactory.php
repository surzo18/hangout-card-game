<?php

namespace Database\Factories\Shipping;

use App\Models\Shipping\Shipping;
use App\Support\Enums\Currency;
use App\Support\Enums\ShippingMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShippingFactory extends Factory
{
    protected $model = Shipping::class;

    public function definition(): array
    {
        $method = ShippingMethod::cases()[fake()->unique()->numberBetween(0, count(ShippingMethod::cases()) - 1)]->value
            ?? ShippingMethod::PACKETA_HOME_DELIVERY->value;

        return [
            Shipping::NAME => $method,
            Shipping::LABEL => ucfirst(str_replace('_', ' ', $method)),
            Shipping::DESCRIPTION => fake()->sentence(),
            Shipping::PRICE => fake()->randomFloat(2, 1, 100),
            Shipping::CURRENCY => fake()->randomElement(Currency::cases())->value,
            Shipping::IS_ACTIVE => true,
            Shipping::SORT_ORDER => fake()->numberBetween(1, 10),
            Shipping::EXTERNAL_PROVIDER => fake()->boolean(),
            Shipping::CONFIG => [],
        ];
    }

    public function specific(ShippingMethod $method): Shipping
    {
        return Shipping::firstOrCreate(
            [Shipping::NAME => $method->value],
            [
                Shipping::LABEL => ucfirst(str_replace('_', ' ', $method->value)),
                Shipping::DESCRIPTION => 'Test shipping method',
                Shipping::PRICE => 5.0,
                Shipping::CURRENCY => Currency::EUR->value,
                Shipping::IS_ACTIVE => true,
                Shipping::SORT_ORDER => 1,
                Shipping::EXTERNAL_PROVIDER => false,
                Shipping::CONFIG => [],
            ]
        );
    }

    public function packetaHomeDelivery(): self
    {
        return $this->state(function () {
            return [
                Shipping::NAME => ShippingMethod::PACKETA_HOME_DELIVERY->value,
                Shipping::LABEL => 'Packeta Home Delivery',
                Shipping::DESCRIPTION => 'Fast delivery with Packeta.',
                Shipping::PRICE => 2.50,
                Shipping::CURRENCY => Currency::EUR->value,
                Shipping::IS_ACTIVE => true,
                Shipping::SORT_ORDER => 1,
                Shipping::EXTERNAL_PROVIDER => false,
                Shipping::CONFIG => [],
            ];
        });
    }
}
