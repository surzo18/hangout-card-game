<?php

use App\Models\Newsletter\Newsletter;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(Newsletter::TABLE, function (Blueprint $table) {
            // Primary
            $table->uuid(Newsletter::ID)
                ->primary()
                ->comment('Primary key (UUID)');

            // Identity
            $table->string(Newsletter::EMAIL, 191)
                ->unique()
                ->comment('Unique email address subscribed to newsletter');

            // Flags
            $table->boolean(Newsletter::IS_ACTIVE)
                ->default(true)
                ->comment('Whether the subscription is currently active');

            $table->boolean(Newsletter::FROM_ORDER)
                ->default(false)
                ->comment('Indicates if the email came from an order process');

            // Meta
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(Newsletter::TABLE);
    }
};
