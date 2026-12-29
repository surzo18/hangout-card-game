<?php

namespace Database\Seeders\User;

use App\Models\User\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the users table.
     *
     * @return void
     */
    public function run(): void
    {
        // Demo administrator with a random password (created only if not exists)
        User::firstOrCreate(
            [User::EMAIL => User::getDefaultAdminData()[User::EMAIL]],
            User::getDefaultAdminData()
        );
        $this->command->info('Default admin user created if not exists.');

        // Sample users
        User::factory()->create();                         // regular
        User::factory()->admin()->create();                // admin
        User::factory()->unverified()->create();           // not verified
        User::factory()->withAvatar()->create();           // with avatar
        User::factory()->admin()->unverified()->create();  // admin not verified
        $this->command->info('Sample users created (admin, verified, unverified, avatar).');
    }
}
