<?php

namespace Database\Seeders\Newsletter;

use App\Models\Newsletter\Newsletter;
use App\Models\User\User;
use Illuminate\Database\Seeder;

class NewsletterSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first available admin user (fallback: any user)
        $user = User::query()
            ->where(User::IS_ADMIN, true)
            ->first()
            ?? User::query()->first();

        if ($user) {
            Newsletter::firstOrCreate(
                [Newsletter::EMAIL => $user->email],
                [
                    Newsletter::IS_ACTIVE => true,
                    Newsletter::FROM_ORDER => false,
                ]
            );
        }

        // Additional test subscribers
        Newsletter::factory()->count(5)->create();
        Newsletter::factory()->count(2)->inactive()->create();
        Newsletter::factory()->count(3)->fromOrder()->create();
        Newsletter::factory()->inactive()->fromOrder()->create();
    }
}
