<?php

namespace Database\Factories\PasswordReset;

use App\Models\PasswordReset\PasswordReset;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PasswordReset>
 */
class PasswordResetFactory extends Factory
{
    protected $model = PasswordReset::class;

    public function definition(): array
    {
        return [
            PasswordReset::EMAIL => $this->faker->safeEmail(),
            PasswordReset::TOKEN => hash('sha256', Str::random(60)),
            PasswordReset::CREATED_AT => now(),
        ];
    }

    /**
     * Generate a token created in the past.
     */
    public function expired(): static
    {
        return $this->state(fn () => [
            PasswordReset::CREATED_AT => now()->subHours(5),
        ]);
    }
}
