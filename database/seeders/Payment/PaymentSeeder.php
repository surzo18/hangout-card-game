<?php

namespace Database\Seeders\Payment;

use App\Models\Payment\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        Payment::factory()->count(10)->create();
    }
}
