<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUsersSeeder extends Seeder
{
    /**
     * Sample accounts for testing (both use the same password).
     */
    public function run(): void
    {
        $password = 'password@123!';

        User::query()->updateOrCreate(
            ['email' => 'duwadikshitiz613@gmail.com'],
            [
                'username' => 'admin',
                'date_of_birth' => '1990-01-15',
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'demo@gmail.com'],
            [
                'username' => 'demo_user',
                'date_of_birth' => '1992-06-20',
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );
    }
}
