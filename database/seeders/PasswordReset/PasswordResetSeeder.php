<?php

namespace Database\Seeders\PasswordReset;

use App\Models\PasswordReset\PasswordReset;
use App\Models\User\User;
use Illuminate\Database\Seeder;

class PasswordResetSeeder extends Seeder
{
    /**
     * Seed the password_resets table with fake and real test entries.
     *
     * Creates a password reset token for the first admin user (if available),
     * plus several random and expired reset entries.
     */
    public function run(): void
    {
        // Get the first available admin user (fallback: any user)
        $user = User::query()
            ->where(User::IS_ADMIN, true)
            ->first() ?? User::query()->first();

        if ($user) {
            PasswordReset::factory()->create([
                PasswordReset::EMAIL => $user->email,
            ]);
        }

        // Generate fake and expired reset entries
        PasswordReset::factory()->count(3)->create();
        PasswordReset::factory()->count(2)->expired()->create();
    }
}
