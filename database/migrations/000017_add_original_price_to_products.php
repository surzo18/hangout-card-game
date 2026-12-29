<?php

use App\Models\Product\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(Product::TABLE, function (Blueprint $table) {
            $table->decimal(Product::ORIGINAL_PRICE, 10, 2)->after(Product::IMAGE_PATH)->default(0)->comment('Original product price before discounts');
        });
    }

    public function down(): void
    {
        Schema::table(Product::TABLE, function (Blueprint $table) {
            $table->dropColumn(Product::ORIGINAL_PRICE);
        });
    }
};
