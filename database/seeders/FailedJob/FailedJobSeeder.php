<?php

namespace Database\Seeders\FailedJob;

use App\Models\FailedJob\FailedJob;
use Illuminate\Database\Seeder;

class FailedJobSeeder extends Seeder
{
    /**
     * Seed the failed_jobs table with fake entries.
     */
    public function run(): void
    {
        FailedJob::factory()->count(5)->create();
    }
}
