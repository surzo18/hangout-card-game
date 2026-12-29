<?php

namespace Database\Seeders;

use Database\Seeders\FailedJob\FailedJobSeeder;
use Database\Seeders\Newsletter\NewsletterSeeder;
use Database\Seeders\Order\OrderSeeder;
use Database\Seeders\OrderHistory\OrderHistorySeeder;
use Database\Seeders\OrderProduct\OrderProductSeeder;
use Database\Seeders\PasswordReset\PasswordResetSeeder;
use Database\Seeders\Payment\PaymentSeeder;
use Database\Seeders\PersonalAccessTokenSeeder\PersonalAccessTokenSeeder;
use Database\Seeders\Product\ProductSeeder;
use Database\Seeders\Settings\SettingsSeeder;
use Database\Seeders\Shipping\ShippingSeeder;
use Database\Seeders\TrackingVisit\TrackingVisitSeeder;
use Database\Seeders\User\UserSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        // Core system users
        $this->call(UserSeeder::class);
        $this->call(PasswordResetSeeder::class);
        $this->call(PersonalAccessTokenSeeder::class);

        // System technical data
        $this->call(FailedJobSeeder::class);
        $this->call(SettingsSeeder::class);

        // Domain entities
        $this->call(ShippingSeeder::class);
        $this->call(ProductSeeder::class);
        $this->call(OrderSeeder::class);
        $this->call(OrderProductSeeder::class);
        $this->call(OrderHistorySeeder::class);
        $this->call(PaymentSeeder::class);

        // Marketing & Analytics
        $this->call(NewsletterSeeder::class);
        $this->call(TrackingVisitSeeder::class);
    }
}
