<?php

use App\Models\TrackingVisit\TrackingVisit;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(TrackingVisit::TABLE, function (Blueprint $table) {
            // Primary
            $table->uuid(TrackingVisit::ID)->primary()->comment('Primary key (UUID)');

            // Source
            $table->string(TrackingVisit::SOURCE, 100)->comment('Tracking source identifier (e.g. email, QR, ad)');

            // Visitor metadata
            $table->ipAddress(TrackingVisit::IP_ADDRESS)->comment('Visitor IP address');
            $table->string(TrackingVisit::USER_AGENT, 1024)->comment('User agent string');
            $table->string(TrackingVisit::REFERER, 2048)->nullable()->comment('Referrer URL');
            $table->string(TrackingVisit::SESSION_ID, 191)->nullable()->comment('Session identifier (if applicable)');

            // Geo & device
            $table->string(TrackingVisit::COUNTRY, 100)->nullable()->comment('Country of visitor');
            $table->string(TrackingVisit::CITY, 100)->nullable()->comment('City of visitor');
            $table->string(TrackingVisit::DEVICE_TYPE, 50)->nullable()->comment('Type of device (e.g. mobile, desktop)');

            // Flags
            $table->boolean(TrackingVisit::IS_UNIQUE)->default(false)->comment('Whether this visit is considered unique');

            // Timestamp
            $table->timestamp(TrackingVisit::VISITED_AT)->comment('When the visit occurred');

            // Meta
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(TrackingVisit::TABLE);
    }
};
