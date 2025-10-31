<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenresTableSeeder extends Seeder
{
    public function run()
    {
        // Insert data into the genres table
        DB::table('genres')->insert([
            ['name' => 'Action'],
            ['name' => 'Adventure'],
            ['name' => 'RPG'],
            ['name' => 'Strategy'],
            ['name' => 'Sports'],
            ['name' => 'Shooter'],
            ['name' => 'Puzzle'],
            ['name' => 'Simulation'],
            ['name' => 'Horror'],
            ['name' => 'Fantasy']
        ]);
    }
}