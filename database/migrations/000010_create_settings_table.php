<?php

use App\Models\Setting\Setting;
use App\Support\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(Setting::TABLE, function (Blueprint $table) {
            $table->id()->comment('Primary key');

            $table->string(Setting::KEY, 191)
            ->unique()
                ->comment('Unique identifier for the setting (e.g. site_name)');

            $table->enum(Setting::TYPE, SettingType::values())
                ->default(SettingType::STRING->value)
                ->comment('The data type of the setting value');

            $table->text(Setting::VALUE)
                ->nullable()
                ->comment('Stored as string. Casted based on type');

            $table->string(Setting::GROUP, 100)
                ->nullable()
                ->index()
                ->comment('Optional group/category (e.g. general, email)');

            $table->string(Setting::LABEL, 255)
                ->nullable()
                ->comment('Human-readable name of the setting');

            $table->text(Setting::DESCRIPTION)
                ->nullable()
                ->comment('Optional help text or purpose of the setting');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(Setting::TABLE);
    }
};
