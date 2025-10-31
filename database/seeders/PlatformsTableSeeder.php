<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class PlatformsTableSeeder extends Seeder
{
    public function run(): void
    {
        // Zet foreign key checks tijdelijk uit
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Leeg de tabel
        DB::table('platforms')->truncate();

        // Zet foreign key checks weer aan
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Voeg platforms toe
        DB::table('platforms')->insert([
            [
                'platform_name' => 'PlayStation 5',
                'logo' => 'ps5.png',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'platform_name' => 'Nintendo Switch',
                'logo' => 'nintendo-switch.png',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'platform_name' => 'PC',
                'logo' => 'pc.png',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'platform_name' => 'Xbox 360',
                'logo' => 'xbox-360.png',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'platform_name' => 'Xbox Series X',
                'logo' => 'xbox-series-x.png',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
