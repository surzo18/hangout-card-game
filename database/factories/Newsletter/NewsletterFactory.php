<?php

namespace Database\Factories\Newsletter;

use App\Models\Newsletter\Newsletter;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Newsletter>
 */
class NewsletterFactory extends Factory
{
    protected $model = Newsletter::class;

    public function definition(): array
    {
        return [
            Newsletter::ID => (string) Str::uuid(),
            Newsletter::EMAIL => $this->faker->unique()->safeEmail(),
            Newsletter::IS_ACTIVE => true,
            Newsletter::FROM_ORDER => false,
        ];
    }

    /**
     * Mark the newsletter as inactive.
     *
     * @return static
     */
    public function inactive(): static
    {
        return $this->state(fn () => [
            Newsletter::IS_ACTIVE => false,
        ]);
    }

    /**
     * Indicate that the subscription was created via an order.
     *
     * @return static
     */
    public function fromOrder(): static
    {
        return $this->state(fn () => [
            Newsletter::FROM_ORDER => true,
        ]);
    }
}
