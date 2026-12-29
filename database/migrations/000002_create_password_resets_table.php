<?php

use App\Models\PasswordReset\PasswordReset;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create(PasswordReset::TABLE, function (Blueprint $table) {
            $table->string(PasswordReset::EMAIL, 191)
                ->index()
                ->comment('Email address requesting password reset');

            $table->string(PasswordReset::TOKEN, 255)
                ->comment('Password reset token');

            $table->timestamp(PasswordReset::CREATED_AT)
                ->nullable()
                ->comment('Timestamp when the reset was requested');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(PasswordReset::TABLE);
    }
};
