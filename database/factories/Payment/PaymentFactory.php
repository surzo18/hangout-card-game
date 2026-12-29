<?php

namespace Database\Factories\Payment;

use App\Models\Order\Order;
use App\Models\Payment\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        $order = Order::query()->inRandomOrder()->first() ?? Order::factory()->create();

        return [
            Payment::ORDER_ID => $order->getKey(),
            Payment::STRIPE_ID => 'pi_' . Str::random(24),
            Payment::STRIPE_STATUS => $this->faker->randomElement(['succeeded', 'pending', 'failed']),
            Payment::METHOD => $this->faker->randomElement([\App\Support\Enums\PaymentMethod::CARD->value, \App\Support\Enums\PaymentMethod::CASH_ON_DELIVERY->value]),
            Payment::CARD_FULLNAME => $this->faker->name(),
            Payment::BILLING_ADDRESS => $this->faker->streetAddress(),
            Payment::BILLING_ADDRESS_LINE2 => $this->faker->secondaryAddress(),
            Payment::BILLING_CITY => $this->faker->city(),
            Payment::BILLING_STATE => $this->faker->state(),
            Payment::BILLING_POSTAL_CODE => $this->faker->postcode(),
            Payment::CHARGE_ID => 'ch_' . Str::random(24),
            Payment::CHARGE_STATUS => $this->faker->randomElement(['succeeded', 'failed']),
            Payment::CHARGE_CREATED_AT => now()->subDays(rand(1, 30)),
            Payment::PAYMENT_BRAND => $this->faker->randomElement(['visa', 'mastercard', 'amex']),
            Payment::PAYMENT_LAST4 => (string) $this->faker->numberBetween(1000, 9999),
            Payment::PAYMENT_EXP_MONTH => $this->faker->numberBetween(1, 12),
            Payment::PAYMENT_EXP_YEAR => now()->year + rand(1, 5),
            Payment::RECEIPT_URL => $this->faker->url(),
            Payment::AMOUNT => $this->faker->numberBetween(1000, 20000),
            Payment::CURRENCY => 'EUR',
        ];
    }
}
