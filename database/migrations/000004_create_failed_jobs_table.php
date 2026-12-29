<?php

use App\Models\FailedJob\FailedJob;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(FailedJob::TABLE, function (Blueprint $table) {
            $table->id(FailedJob::ID)
                ->comment('Primary key');

            $table->string(FailedJob::UUID, 36)
                ->unique()
                ->comment('Universally unique job identifier');

            $table->string(FailedJob::CONNECTION, 100)
                ->comment('Connection name used by queue');

            $table->string(FailedJob::QUEUE, 100)
                ->comment('Queue name');


            $table->longText(FailedJob::PAYLOAD)
                ->comment('Serialized job payload');

            $table->longText(FailedJob::EXCEPTION)
                ->comment('Exception thrown during job execution');

            $table->timestamp(FailedJob::FAILED_AT)
                ->useCurrent()
                ->comment('Time when the job failed');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(FailedJob::TABLE);
    }
};
