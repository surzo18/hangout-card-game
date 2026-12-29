<?php

namespace Database\Factories\User;

use App\Models\User\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            User::NAME => $this->faker->name(),
            User::EMAIL => $this->faker->unique()->safeEmail(),
            User::PHONE => $this->faker->optional()->phoneNumber(),
            User::AVATAR => null,
            User::TIMEZONE => 'Europe/Bratislava',
            User::EMAIL_VERIFIED_AT => now(),
            User::PASSWORD => bcrypt(bin2hex(random_bytes(32))),
            User::IS_ADMIN => false,
            User::REMEMBER_TOKEN => Str::random(10),
        ];
    }

    /**
     * Mark the user as an admin.
     */
    public function admin(): static
    {
        return $this->state([
            User::IS_ADMIN => true,
        ]);
    }

    /**
     * Mark the user as unverified.
     */
    public function unverified(): static
    {
        return $this->state([
            User::EMAIL_VERIFIED_AT => null,
        ]);
    }

    /**
     * Add a fake avatar image.
     */
    public function withAvatar(): static
    {
        return $this->state([
            User::AVATAR => $this->faker->imageUrl(300, 300, 'people'),
        ]);
    }
}
