<?php

use App\Models\User\User;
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
        Schema::create(User::TABLE, function (Blueprint $table) {
            $table->id(User::ID)
                ->comment('Primary key (UUID)');

            // Identity
            $table->string(User::NAME, 100)
                ->comment('Full name of the user');

            $table->string(User::EMAIL, 191)
                ->unique()
                ->comment('Unique email address used for login and communication');

            $table->string(User::PHONE, 30)
                ->nullable()
                ->comment('Optional contact phone number');

            $table->string(User::AVATAR, 2083)
                ->nullable()
                ->comment('URL to the user avatar image');

            $table->string(User::TIMEZONE, 64)
                ->nullable()
                ->default('Europe/Bratislava')
                ->comment('Preferred timezone for displaying times');

            // Auth
            $table->timestamp(User::EMAIL_VERIFIED_AT)
                ->nullable()
                ->comment('Timestamp when email was verified');

            $table->string(User::PASSWORD)
                ->comment('Hashed user password');

            $table->boolean(User::IS_ADMIN)
                ->default(false)
                ->comment('Whether the user is an admin');

            // Session
            $table->rememberToken()
                ->comment('Token used for "remember me" functionality');

            $table->timestamps();
            $table->softDeletes()->comment('Soft delete timestamp');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(User::TABLE);
    }
};
