<?php


use App\Models\Cache\Cache;
use App\Models\Cache\CacheLock;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(Cache::TABLE, function (Blueprint $table) {
            $table->string(Cache::KEY, 191)
                ->primary()
                ->comment('Cache key identifier');

            $table->mediumText(Cache::VALUE)
                ->comment('Serialized cache value');

            $table->integer(Cache::EXPIRATION)
                ->comment('Unix timestamp when the cache expires');
        });

        Schema::create(CacheLock::TABLE, function (Blueprint $table) {
            $table->string(CacheLock::KEY, 191)
                ->primary()
                ->comment('Lock key');

            $table->string(CacheLock::OWNER, 191)
                ->comment('Identifier for lock owner (e.g., process ID)');

            $table->integer(CacheLock::EXPIRATION)
                ->comment('Unix timestamp when the lock expires');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(CacheLock::TABLE);
        Schema::dropIfExists(Cache::TABLE);
    }
};
