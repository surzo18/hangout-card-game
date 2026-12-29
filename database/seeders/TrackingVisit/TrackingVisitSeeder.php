<?php

namespace Database\Seeders\TrackingVisit;

use App\Models\TrackingVisit\TrackingVisit;
use Illuminate\Database\Seeder;

class TrackingVisitSeeder extends Seeder
{
    public function run(): void
    {
        TrackingVisit::factory()->count(50)->create();
    }
}
