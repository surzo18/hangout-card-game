<?php

namespace Database\Seeders\Settings;

use App\Models\Setting\Setting;
use App\Support\Enums\SettingsEnum;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        Setting::upsert(SettingsEnum::definitions(), [Setting::KEY]);
    }
}
