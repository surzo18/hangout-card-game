<?php

use App\Models\OrderHistory\OrderHistory;
use App\Models\User\User;
use App\Support\Enums\OrderStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(OrderHistory::TABLE, function (Blueprint $table) {
            // Primary
            $table->ulid(OrderHistory::ID)->primary()->comment('Primary key (ULID)');

            // Foreign keys
            $table->uuid(OrderHistory::ORDER_ID)->comment('Foreign key to the order');
            $table->foreign(OrderHistory::ORDER_ID)->references('id')->on('orders')->onDelete('cascade');

            $table->foreignId(OrderHistory::USER_ID)->nullable()->constrained(User::TABLE, User::ID)->nullOnDelete()->comment('User who made the change (nullable)');

            // Status tracking
            $table->enum(OrderHistory::STATUS, array_column(OrderStatus::cases(), 'value'))
                ->default(OrderStatus::CREATED->value)
                ->comment('Status set for the order');

            $table->timestamp(OrderHistory::STATUS_CHANGED_AT)
                ->nullable()
                ->comment('Exact moment the status was changed');

            $table->text(OrderHistory::NOTE)
                ->nullable()
                ->comment('Optional internal note');

            // Meta
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(OrderHistory::TABLE);
    }
};
