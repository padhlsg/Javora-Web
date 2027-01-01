<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@javora.test'],
            [
                'name' => 'Admin Javora',
                'role' => User::ROLE_ADMIN,
                'xp' => 0,
                'level' => 1,
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'budi@javora.test'],
            [
                'name' => 'Budi Santoso',
                'role' => User::ROLE_STUDENT,
                'xp' => 40,
                'level' => 1,
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'siti@javora.test'],
            [
                'name' => 'Siti Aminah',
                'role' => User::ROLE_STUDENT,
                'xp' => 0,
                'level' => 1,
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $this->call(OopTopicsSeeder::class);
    }
}
