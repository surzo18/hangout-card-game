<?php

use App\Models\Shipping\Shipping;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create(Shipping::TABLE, function (Blueprint $table) {
            // Primary
            $table->uuid(Shipping::ID)->primary()->comment('Primary key (UUID)');

            // Delivery method
            $table->string(Shipping::NAME, 50)
                ->unique()
                ->comment('Shipping method enum value (e.g. "pickup", "home_delivery")');

            // Display values
            $table->string(Shipping::LABEL)
                ->comment('Label for display (e.g. "Home Delivery")');

            $table->text(Shipping::DESCRIPTION)
                ->nullable()
                ->comment('Optional description for UI');

            // Pricing
            $table->decimal(Shipping::PRICE, 8, 2)
                ->default(0)
                ->comment('Shipping price in EUR (decimal)');

            $table->string(Shipping::CURRENCY, 3)
                ->default('EUR')
                ->comment('Currency (ISO 4217)');

            // Behavior
            $table->boolean(Shipping::IS_ACTIVE)
                ->default(true)
                ->comment('Whether this method is enabled');

            $table->integer(Shipping::SORT_ORDER)
                ->default(0)
                ->comment('Sort priority in list');

            $table->boolean(Shipping::EXTERNAL_PROVIDER)
                ->default(false)
                ->comment('True if provided externally (e.g. Packeta)');

            $table->json(Shipping::CONFIG)
                ->nullable()
                ->comment('Optional JSON config');

            // Timestamps & soft delete
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(Shipping::TABLE);
    }
};
