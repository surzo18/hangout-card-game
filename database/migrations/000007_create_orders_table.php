<?php

use App\Models\Order\Order;
use App\Models\Shipping\Shipping;
use App\Support\Enums\Currency;
use App\Support\Enums\OrderStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(Order::TABLE, function (Blueprint $table) {
            // Primary
            $table->uuid(Order::ID)->primary()->comment('Primary key (UUID)');
            $table->unsignedBigInteger(Order::ORDER_NUMBER)->unique()->comment('Sequential order number');

            // Customer identity
            $table->string(Order::EMAIL, 191)->index()->comment('Customer email address');
            $table->string(Order::FIRSTNAME, 100)->nullable()->comment('Customer first name');
            $table->string(Order::SURNAME, 100)->nullable()->comment('Customer surname');
            $table->string(Order::PHONE, 30)->nullable()->comment('Phone number');

            // Address
            $table->string(Order::STREET, 255)->nullable()->comment('Street name');
            $table->string(Order::HOUSE_NUMBER, 20)->nullable()->comment('House number');
            $table->string(Order::CITY, 100)->nullable()->comment('City');
            $table->string(Order::POSTAL_CODE, 20)->nullable()->comment('Postal code');
            $table->string(Order::COUNTRY, 100)->nullable()->comment('Country');

            // Order financials
            $table->bigInteger(Order::ORDER_TOTAL_PRICE)->nullable()->comment('Total price in cents');
            $table->string(Order::CURRENCY, 3)->default(Currency::EUR->value)->comment('Currency (ISO 4217)');

            // Status & delivery
            $table->string(Order::STATUS, 50)->default(OrderStatus::PENDING)->comment('Current order status');
            $table->uuid(Order::SHIPPING_TYPE)->nullable()->comment('Reference to shipping method');
            $table->string(Order::ZBOX_NAME, 255)->nullable()->comment('Pickup point name (Z-Box)');
            $table->string(Order::ZBOX_ID, 100)->nullable()->comment('Pickup point ID (Z-Box)');

            // Meta
            $table->boolean(Order::AGREE_TERMS)->default(false)->comment('User agreed to terms and conditions');
            $table->boolean(Order::CONFIRM_AGE)->default(false)->comment('User confirmed they are of legal age');
            $table->boolean(Order::SUBSCRIBE_NEWSLETTER)->default(false)->comment('User subscribed to newsletter');

            // Foreign keys
            $table->foreign(Order::SHIPPING_TYPE)->references(Shipping::ID)->on(Shipping::TABLE)->nullOnDelete();

            $table->timestamps();

            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(Order::TABLE);
    }
};
