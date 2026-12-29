<?php

namespace Database\Seeders\PersonalAccessTokenSeeder;

use App\Models\PersonalAccessToken\PersonalAccessToken;
use Illuminate\Database\Seeder;

class PersonalAccessTokenSeeder extends Seeder
{
    /**
     * Seed the personal_access_tokens table with example tokens.
     */
    public function run(): void
    {
        // Token for user ID 1 (if exists)
        PersonalAccessToken::factory()->create([
            PersonalAccessToken::TOKENABLE_ID => 1,
            PersonalAccessToken::TOKENABLE_TYPE => 'App\Models\User',
        ]);

        // More random tokens
        PersonalAccessToken::factory()->count(3)->create();
        PersonalAccessToken::factory()->expired()->create();
    }
}
