<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // Voer andere seeders uit
        $this->call([
            PlatformsTableSeeder::class,
            DeveloperSeeder::class,
            GenresTableSeeder::class,
            GamesTableSeeder::class,
            PostsTableSeeder::class,
                GamePlatformTableSeeder::class,

        ]);
    }
}
