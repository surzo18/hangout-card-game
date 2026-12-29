<?php

use App\Models\Order\Order;
use App\Support\Enums\PaymentMethod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table(Order::TABLE, function (Blueprint $table) {
            $table->string(Order::PAYMENT_METHOD, 50)
                ->default(PaymentMethod::CARD->value)
                ->after(Order::COUNTRY);
        });
    }

    public function down(): void
    {
        Schema::table(Order::TABLE, function (Blueprint $table) {
            $table->dropColumn(Order::PAYMENT_METHOD);
        });
    }
};
