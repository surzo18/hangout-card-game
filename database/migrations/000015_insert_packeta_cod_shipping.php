<?php

use App\Models\Shipping\Shipping;
use App\Support\Enums\Currency;
use App\Support\Enums\ShippingMethod;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up(): void
    {
        Shipping::firstOrCreate(
            [Shipping::NAME => ShippingMethod::PACKETA_CASH_ON_DELIVERY->value],
            [
                Shipping::LABEL => ShippingMethod::PACKETA_CASH_ON_DELIVERY->label(),
                Shipping::DESCRIPTION => 'Cash on delivery via Packeta.',
                Shipping::PRICE => 5.0,
                Shipping::CURRENCY => Currency::EUR,
                Shipping::IS_ACTIVE => true,
                Shipping::SORT_ORDER => ShippingMethod::PACKETA_CASH_ON_DELIVERY->sortOrder(),
                Shipping::EXTERNAL_PROVIDER => true,
                Shipping::CONFIG => ['cash_on_delivery_fee' => 2.5],
            ]
        );
    }

    public function down(): void
    {
        $shipping = Shipping::where(Shipping::NAME, ShippingMethod::PACKETA_CASH_ON_DELIVERY->value)->first();
        if ($shipping) {
            $shipping->delete();
        }
    }
};
