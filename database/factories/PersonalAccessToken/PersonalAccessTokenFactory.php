<?php

namespace Database\Factories\PersonalAccessToken;

use App\Models\PersonalAccessToken\PersonalAccessToken;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PersonalAccessToken>
 */
class PersonalAccessTokenFactory extends Factory
{
    protected $model = PersonalAccessToken::class;

    public function definition(): array
    {
        return [
            PersonalAccessToken::TOKENABLE_TYPE => 'App\Models\User',
            PersonalAccessToken::TOKENABLE_ID => 1,
            PersonalAccessToken::NAME => 'API Token',
            PersonalAccessToken::TOKEN => hash('sha256', Str::random(60)),
            PersonalAccessToken::ABILITIES => json_encode(['*']),
            PersonalAccessToken::LAST_USED_AT => now()->subDays(rand(0, 10)),
        ];
    }

    /**
     * Create expired token (not used in long time).
     */
    public function expired(): static
    {
        return $this->state(fn () => [
            PersonalAccessToken::LAST_USED_AT => now()->subMonths(6),
        ]);
    }
}
