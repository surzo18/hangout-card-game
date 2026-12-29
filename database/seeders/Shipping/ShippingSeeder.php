<?php

namespace Database\Seeders\Shipping;

use App\Models\Shipping\Shipping;
use App\Support\Enums\Currency;
use App\Support\Enums\ShippingMethod;
use Illuminate\Database\Seeder;

/**
 * Class ShippingSeeder
 *
 * Seeds shipping methods with default or randomized data.
 * Packeta-related methods are seeded with fixed values, the rest via factory.
 */
class ShippingSeeder extends Seeder
{
    /**
     * Run the shipping seed process.
     *
     * @return void
     */
    public function run(): void
    {
        $this->createFixed(ShippingMethod::PACKETA_PICKUP_POINT, 2.5);
        $this->createFixed(ShippingMethod::PACKETA_HOME_DELIVERY, 6);
        $this->createFixed(
            ShippingMethod::PACKETA_CASH_ON_DELIVERY,
            5,
            ['cash_on_delivery_fee' => 2.5]
        );

        // Seed other delivery methods using factory
        foreach (ShippingMethod::cases() as $method) {
            if (in_array($method, [
                ShippingMethod::PACKETA_PICKUP_POINT,
                ShippingMethod::PACKETA_HOME_DELIVERY,
                ShippingMethod::PACKETA_CASH_ON_DELIVERY,
            ], true)) {
                continue;
            }

            Shipping::factory()->create([
                Shipping::NAME => $method->value,
                Shipping::LABEL => $method->label(),
                Shipping::DESCRIPTION => $this->defaultDescription($method),
                Shipping::SORT_ORDER => $method->sortOrder(),
            ]);
        }
    }

    /**
     * Create a fixed shipping method with given price.
     *
     * @param ShippingMethod $method
     * @param float $price Price in cents
     * @return void
     */
    protected function createFixed(ShippingMethod $method, float $price, array $config = []): void
    {
        Shipping::firstOrCreate(
            [Shipping::NAME => $method->value],
            [
                Shipping::LABEL => $method->label(),
                Shipping::DESCRIPTION => $this->defaultDescription($method),
                Shipping::PRICE => $price,
                Shipping::CURRENCY => Currency::EUR,
                Shipping::IS_ACTIVE => true,
                Shipping::SORT_ORDER => $method->sortOrder(),
                Shipping::EXTERNAL_PROVIDER => true,
                Shipping::CONFIG => $config,
            ]
        );
    }

    /**
     * Get a default description string for a shipping method.
     *
     * @param ShippingMethod $method
     * @return string
     */
    protected function defaultDescription(ShippingMethod $method): string
    {
        return match ($method) {
            ShippingMethod::PACKETA_PICKUP_POINT => __('Pickup from a Packeta drop-off location or Z-Box.'),
            ShippingMethod::PACKETA_HOME_DELIVERY => __('Delivered to your address via Packeta courier.'),
            ShippingMethod::PACKETA_CASH_ON_DELIVERY => __('Cash on delivery via Packeta.'),
            ShippingMethod::COURIER => __('Delivered by a generic courier service.'),
            ShippingMethod::STORE_PICKUP => __('Collect the order from our store.'),
            ShippingMethod::LOCKER_PICKUP => __('Pickup from a secure parcel locker near you.'),
            ShippingMethod::POST_OFFICE_PICKUP => __('Pickup from your local post office.'),
            ShippingMethod::DROPOFF_POINT => __('Pickup from a partner pickup point (e.g. GLS).'),
            default => __('Standard shipping method.'),
        };
    }
}
