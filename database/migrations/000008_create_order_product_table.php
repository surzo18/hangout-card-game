<?php

use App\Models\Order\Order;
use App\Models\OrderProduct\OrderProduct;
use App\Models\Product\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(OrderProduct::TABLE, function (Blueprint $table) {
            $table->id()->comment('Primary key');

            $table->foreignUuid(OrderProduct::ORDER_ID)
                ->comment('ID of the related order')
                ->constrained(Order::TABLE)
                ->onDelete('cascade');

            $table->foreignUlid(OrderProduct::PRODUCT_ID)
                ->comment('ID of the related product')
                ->constrained(Product::TABLE)
                ->onDelete('cascade');

            $table->unsignedInteger(OrderProduct::QUANTITY)
                ->default(1)
                ->comment('Number of units of the product in the order');

            $table->decimal(OrderProduct::PRICE, 10, 2)
                ->comment('Product price at the time of purchase (without VAT/discount)');

            $table->timestamps();

            $table->unique([OrderProduct::ORDER_ID, OrderProduct::PRODUCT_ID], 'order_product_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(OrderProduct::TABLE);
    }
};
