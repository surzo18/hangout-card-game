<?php

namespace Database\Factories\TrackingVisit;

use App\Models\TrackingVisit\TrackingVisit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TrackingVisit>
 */
class TrackingVisitFactory extends Factory
{
    protected $model = TrackingVisit::class;

    public function definition(): array
    {
        return [
            TrackingVisit::ID => (string) Str::uuid(),
            TrackingVisit::SOURCE => $this->faker->randomElement(['email', 'qr_sticker', 'instagram', 'tiktok', 'referral']),
            TrackingVisit::IP_ADDRESS => $this->faker->ipv4(),
            TrackingVisit::USER_AGENT => $this->faker->userAgent(),
            TrackingVisit::REFERER => $this->faker->url(),
            TrackingVisit::SESSION_ID => Str::random(32),
            TrackingVisit::COUNTRY => $this->faker->country(),
            TrackingVisit::CITY => $this->faker->city(),
            TrackingVisit::DEVICE_TYPE => $this->faker->randomElement(['desktop', 'mobile', 'tablet']),
            TrackingVisit::IS_UNIQUE => $this->faker->boolean(80),
            TrackingVisit::VISITED_AT => $this->faker->dateTimeBetween('-30 days', 'now'),
            TrackingVisit::CREATED_AT => now(),
            TrackingVisit::UPDATED_AT => now(),
        ];
    }
}
