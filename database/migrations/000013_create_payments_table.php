<?php

use App\Models\Payment\Payment;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(Payment::TABLE, function (Blueprint $table) {
            // Primary
            $table->uuid(Payment::ID)->primary()->comment('Primary key (UUID)');

            // Relations
            $table->uuid(Payment::ORDER_ID)
                ->index()
                ->comment('Foreign key to orders table');
            $table->foreign(Payment::ORDER_ID)
                ->references('id')
                ->on('orders')
                ->onDelete('cascade');

            // Stripe identifiers
            $table->string(Payment::STRIPE_ID, 191)->unique()->comment('Stripe payment intent ID');
            $table->string(Payment::STRIPE_STATUS, 50)->comment('Stripe payment status');

            // Payment method
            $table->string(Payment::METHOD, 50)->nullable()->comment('Card or payment method');
            $table->string(Payment::CARD_FULLNAME, 100)->nullable()->comment('Name on card');

            // Billing address
            $table->string(Payment::BILLING_ADDRESS, 255)->nullable();
            $table->string(Payment::BILLING_ADDRESS_LINE2, 255)->nullable();
            $table->string(Payment::BILLING_CITY, 100)->nullable();
            $table->string(Payment::BILLING_STATE, 100)->nullable();
            $table->string(Payment::BILLING_POSTAL_CODE, 20)->nullable();

            // Charge info
            $table->string(Payment::CHARGE_ID, 100)->nullable()->comment('Stripe charge ID');
            $table->string(Payment::CHARGE_STATUS, 50)->nullable();
            $table->timestamp(Payment::CHARGE_CREATED_AT)->nullable();

            // Card metadata
            $table->string(Payment::PAYMENT_BRAND, 50)->nullable();
            $table->string(Payment::PAYMENT_LAST4, 4)->nullable();
            $table->tinyInteger(Payment::PAYMENT_EXP_MONTH)->nullable();
            $table->smallInteger(Payment::PAYMENT_EXP_YEAR)->nullable();

            // Financials
            $table->integer(Payment::AMOUNT)->comment('Amount paid in cents');
            $table->string(Payment::CURRENCY, 3)->default('EUR')->comment('ISO 4217 currency code');

            // Receipt
            $table->string(Payment::RECEIPT_URL, 2083)->nullable()->comment('Stripe receipt URL');

            // Meta
            $table->timestamps();

            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(Payment::TABLE);
    }
};
