<?php

use App\Models\PersonalAccessToken\PersonalAccessToken;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create(PersonalAccessToken::TABLE, function (Blueprint $table) {
            // Primary Key
            $table->id(PersonalAccessToken::ID)
                ->comment('Primary key');

            // Morph relation to authenticatable models (e.g. User)
            $table->string(PersonalAccessToken::TOKENABLE_TYPE, 191)
                ->comment('Model type (e.g. App\\Models\\User)');

            $table->unsignedBigInteger(PersonalAccessToken::TOKENABLE_ID)
                ->comment('ID of related authenticatable model');

            $table->index(
                [PersonalAccessToken::TOKENABLE_TYPE, PersonalAccessToken::TOKENABLE_ID],
                'tokenable_index'
            );

            // Token identity & scope
            $table->string(PersonalAccessToken::NAME, 191)
                ->comment('Human-readable token label');

            $table->string(PersonalAccessToken::TOKEN, 64)
                ->unique()
                ->comment('Hashed token identifier');

            $table->text(PersonalAccessToken::ABILITIES)
                ->nullable()
                ->comment('Token capabilities or scopes (as JSON array)');

            // Tracking usage
            $table->timestamp(PersonalAccessToken::LAST_USED_AT)
                ->nullable()
                ->comment('Last time this token was used');

            // Meta
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(PersonalAccessToken::TABLE);
    }
};
