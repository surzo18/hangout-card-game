<?php

namespace Database\Factories\Order;

use App\Models\Order\Order;
use App\Models\Shipping\Shipping;
use App\Support\Enums\ShippingMethod;
use App\Support\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            Order::ID => Str::uuid()->toString(),
            Order::ORDER_NUMBER => $this->faker->unique()->numberBetween(100000, 999999),
            Order::EMAIL => $this->faker->unique()->safeEmail(),
            Order::FIRSTNAME => $this->faker->firstName(),
            Order::SURNAME => $this->faker->lastName(),
            Order::PHONE => $this->faker->phoneNumber(),
            Order::STREET => $this->faker->streetName(),
            Order::HOUSE_NUMBER => $this->faker->buildingNumber(),
            Order::CITY => $this->faker->city(),
            Order::POSTAL_CODE => $this->generateValidPostalCode(),
            Order::COUNTRY => $this->faker->country(),
            Order::ORDER_TOTAL_PRICE => $this->faker->numberBetween(2000, 15000),
            Order::CURRENCY => 'EUR',
            Order::STATUS => OrderStatus::PENDING->value,
            Order::SHIPPING_TYPE => Shipping::inRandomOrder()->value(Shipping::ID),
            Order::ZBOX_NAME => $this->faker->company(),
            Order::ZBOX_ID => 'ZB-' . strtoupper(Str::random(6)),
        ];
    }

    /** @return static */
    public function created(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::CREATED->value]);
    }

    /** @return static */
    public function awaitingPayment(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::AWAITING_PAYMENT->value]);
    }

    /** @return static */
    public function pending(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::PENDING->value]);
    }

    /** @return static */
    public function processing(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::PROCESSING->value]);
    }

    /** @return static */
    public function shipped(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::SHIPPED->value]);
    }

    /** @return static */
    public function completed(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::COMPLETED->value]);
    }

    /** @return static */
    public function onHold(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::ON_HOLD->value]);
    }

    /** @return static */
    public function cancelled(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::CANCELLED->value]);
    }

    /** @return static */
    public function failed(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::FAILED->value]);
    }

    /** @return static */
    public function refunded(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::REFUNDED->value]);
    }

    /** @return static */
    public function returned(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::RETURNED->value]);
    }

    /** @return static */
    public function disputed(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::DISPUTED->value]);
    }

    /** @return static */
    public function draft(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::DRAFT->value]);
    }

    /** @return static */
    public function expired(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::EXPIRED->value]);
    }

    /** @return static */
    public function delayed(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::DELAYED->value]);
    }

    /** @return static */
    public function preordered(): static
    {
        return $this->state(fn () => [Order::STATUS => OrderStatus::PREORDERED->value]);
    }

    /**
     * Set delivery type to home delivery (without ZBOX fields).
     *
     * @return static
     */
    public function homeDelivery(): static
    {
        return $this->state(fn () => [
            Order::SHIPPING_TYPE => Shipping::where(Shipping::NAME, ShippingMethod::PACKETA_HOME_DELIVERY->value)->value(Shipping::ID),
            Order::ZBOX_NAME => null,
            Order::ZBOX_ID => null,
        ]);
    }

    /**
     * Set delivery type to Z-BOX pickup.
     *
     * @return static
     */
    public function zboxPickup(): static
    {
        return $this->state(fn () => [
            Order::SHIPPING_TYPE => Shipping::where(Shipping::NAME, ShippingMethod::PACKETA_PICKUP_POINT->value)->value(Shipping::ID),
            Order::ZBOX_NAME => 'Zásielkovňa Z-BOX',
            Order::ZBOX_ID => 'ZB-' . strtoupper(Str::random(6)),
        ]);
    }

    /**
     * @return string
     */
    private function generateValidPostalCode(): string
    {
        return (string) $this->faker->numberBetween(10000, 99999);
    }

}
