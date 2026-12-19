<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException(
                'DatabaseSeeder refuses to create demo accounts (password "password") when APP_ENV=production.'
            );
        }

        $admin = \App\Models\User::factory()->create([
            'name' => 'System Admin',
            'email' => 'admin@kmexplorer.com',
            'password' => 'password',
        ]);
        $admin->forceFill(['role' => \App\Enums\UserRole::ADMIN])->save();

        \App\Models\User::factory()->create([
            'name' => 'Regular Traveler',
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $this->call([
            CategorySeeder::class,
            CitySeeder::class,
            PlaceSeeder::class,
            PlaceMediaSeeder::class,
            PlaceComparisonSeeder::class,
            TourSeeder::class,
            AiSeeder::class,
        ]);
    }
}
