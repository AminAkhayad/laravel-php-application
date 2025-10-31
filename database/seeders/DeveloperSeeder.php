<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class DeveloperSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('developers')->insert(
            collect([
                'Nintendo',
                'CD Projekt Red',
                'EA Sports',
                'Infinity Ward',
                'Mojang',
                'Capcom',
                'FromSoftware',
                'Team Cherry',
                'Epic Games',
                'ConcernedApe',
                'Maddy Makes Games',
                'Blizzard Entertainment',
                'Supergiant Games',
                'Innersloth',
            ])->map(function ($name) {
                return [
                    'name' => $name,
                    'website' => fake()->url(),
                    'logo' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            })->toArray()
        );
    }
}
