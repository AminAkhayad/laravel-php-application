<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GamesTableSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('game_platform')->truncate();
        DB::table('games')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Haal developers op als ['naam' => id]
        $developers = DB::table('developers')->pluck('id', 'name');

        DB::table('games')->insert([
            [
                'title' => 'The Legend of Zelda: Breath of the Wild',
                'description' => 'An open-world action-adventure game set in the kingdom of Hyrule.',
                'big_description' => 'A critically acclaimed game...',
                'developer_id' => $developers['Nintendo'],
                'release_date' => '2017-03-03',
                'rating' => 10,
                'img' => 'zelda.jpg',
                'genre_id' => 2,
            ],
            [
                'title' => 'Super Mario Odyssey',
                'description' => 'A 3D platformer where Mario travels across kingdoms to rescue Princess Peach.',
                'big_description' => "An innovative and charming platformer...",
                'developer_id' => $developers['Nintendo'],
                'release_date' => '2017-10-27',
                'rating' => 10,
                'img' => 'mario_odyssey.jpg',
                'genre_id' => 2,
            ],
            [
                'title' => 'The Witcher 3: Wild Hunt',
                'description' => 'A story-driven action RPG...',
                'big_description' => 'Widely regarded as one of the best RPGs...',
                'developer_id' => $developers['CD Projekt Red'],
                'release_date' => '2015-05-19',
                'rating' => 10,
                'img' => 'witcher3.jpg',
                'genre_id' => 3,
            ],
            [
                'title' => 'FIFA 22',
                'description' => 'A football simulation game...',
                'big_description' => 'The latest installment in the FIFA series...',
                'developer_id' => $developers['EA Sports'],
                'release_date' => '2021-10-01',
                'rating' => 8,
                'img' => 'fifa22.jpg',
                'genre_id' => 5,
            ],
            [
                'title' => 'Call of Duty: Warzone',
                'description' => 'A free-to-play battle royale game...',
                'big_description' => 'An intense and fast-paced battle royale experience...',
                'developer_id' => $developers['Infinity Ward'],
                'release_date' => '2020-03-10',
                'rating' => 9,
                'img' => 'warzone.jpg',
                'genre_id' => 6,
            ],
            [
                'title' => 'Minecraft',
                'description' => 'A sandbox game that allows players to build...',
                'big_description' => 'A cultural phenomenon...',
                'developer_id' => $developers['Mojang'],
                'release_date' => '2011-11-18',
                'rating' => 10,
                'img' => 'minecraft.jpg',
                'genre_id' => 8,
            ],
            [
                'title' => 'Resident Evil Village',
                'description' => 'A survival horror game...',
                'big_description' => 'The latest installment in the Resident Evil series...',
                'developer_id' => $developers['Capcom'],
                'release_date' => '2021-05-07',
                'rating' => 9,
                'img' => 're_village.jpg',
                'genre_id' => 9,
            ],
            [
                'title' => 'Elden Ring',
                'description' => 'An action RPG developed by FromSoftware...',
                'big_description' => 'A groundbreaking RPG from the creators of Dark Souls...',
                'developer_id' => $developers['FromSoftware'],
                'release_date' => '2022-02-25',
                'rating' => 10,
                'img' => 'elden_ring.jpg',
                'genre_id' => 3,
            ],
            [
                'title' => 'Hollow Knight',
                'description' => 'A challenging Metroidvania game...',
                'big_description' => 'An atmospheric and deeply engaging Metroidvania...',
                'developer_id' => $developers['Team Cherry'],
                'release_date' => '2017-02-24',
                'rating' => 9,
                'img' => 'hollow_knight.jpg',
                'genre_id' => 2,
            ],
            [
                'title' => 'Fortnite',
                'description' => 'A battle royale game...',
                'big_description' => 'A global phenomenon...',
                'developer_id' => $developers['Epic Games'],
                'release_date' => '2017-07-25',
                'rating' => 9,
                'img' => 'fortnite.jpg',
                'genre_id' => 6,
            ],
            [
                'title' => 'Stardew Valley',
                'description' => 'A farming simulation game...',
                'big_description' => 'A relaxing yet addictive game...',
                'developer_id' => $developers['ConcernedApe'],
                'release_date' => '2016-02-26',
                'rating' => 10,
                'img' => 'stardew_valley.jpg',
                'genre_id' => 8,
            ],
            [
                'title' => 'Celeste',
                'description' => 'A precision platformer...',
                'big_description' => 'A beautifully crafted platformer...',
                'developer_id' => $developers['Maddy Makes Games'],
                'release_date' => '2018-01-25',
                'rating' => 10,
                'img' => 'celeste.jpg',
                'genre_id' => 2,
            ],
            [
                'title' => 'Overwatch 2',
                'description' => 'A team-based multiplayer shooter...',
                'big_description' => 'Overwatch 2 builds upon its predecessor...',
                'developer_id' => $developers['Blizzard Entertainment'],
                'release_date' => '2022-10-04',
                'rating' => 9,
                'img' => 'overwatch2.jpg',
                'genre_id' => 6,
            ],
            [
                'title' => 'Animal Crossing: New Horizons',
                'description' => 'A life simulation game...',
                'big_description' => 'A soothing and immersive life simulation game...',
                'developer_id' => $developers['Nintendo'],
                'release_date' => '2020-03-20',
                'rating' => 10,
                'img' => 'animal_crossing.jpg',
                'genre_id' => 8,
            ],
            [
                'title' => 'Dark Souls III',
                'description' => 'An action RPG known for its challenging combat...',
                'big_description' => 'The culmination of the Dark Souls series...',
                'developer_id' => $developers['FromSoftware'],
                'release_date' => '2016-04-12',
                'rating' => 10,
                'img' => 'dark_souls3.jpg',
                'genre_id' => 3,
            ],
            [
                'title' => 'Hades',
                'description' => 'A roguelike dungeon crawler...',
                'big_description' => 'A fast-paced and challenging dungeon crawler...',
                'developer_id' => $developers['Supergiant Games'],
                'release_date' => '2020-09-17',
                'rating' => 9,
                'img' => 'hades.jpg',
                'genre_id' => 3,
            ],
            [
                'title' => 'Among Us',
                'description' => 'A social deduction game...',
                'big_description' => 'A simple yet highly engaging social game...',
                'developer_id' => $developers['Innersloth'],
                'release_date' => '2018-06-15',
                'rating' => 8,
                'img' => 'among_us.jpg',
                'genre_id' => 10,
            ],
        ]);
    }
}
