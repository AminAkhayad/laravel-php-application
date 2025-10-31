<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GamePlatformTableSeeder extends Seeder
{
    public function run()
    {
        $gamePlatformMap = [
            'The Legend of Zelda: Breath of the Wild' => [1],
            'Super Mario Odyssey' => [1],
            'The Witcher 3: Wild Hunt' => [5, 4, 1],
            'FIFA 22' => [5, 4, 2, 3],
            'Call of Duty: Warzone' => [5, 4, 2, 3],
            'Minecraft' => [5, 4, 1],
            'Resident Evil Village' => [5, 4, 2, 3],
            'Elden Ring' => [5, 4, 2, 3],
            'Hollow Knight' => [5, 4, 1],
            'Fortnite' => [5, 4, 2, 3],
            'Stardew Valley' => [5, 4, 1],
            'Celeste' => [5, 4, 1],
            'Overwatch 2' => [5, 4, 2, 3],
            'Animal Crossing: New Horizons' => [1],
            'Dark Souls III' => [5, 4],
            'Hades' => [5, 4, 2, 1],
            'Among Us' => [5, 1],
        ];

        foreach ($gamePlatformMap as $title => $platformIds) {
            $game = DB::table('games')->where('title', $title)->first();

            if ($game) {
                foreach ($platformIds as $platformId) {
                    DB::table('game_platform')->insert([
                        'game_id' => $game->id,
                        'platform_id' => $platformId,
                    ]);
                }
            }
        }
    }
}
