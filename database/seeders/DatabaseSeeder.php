<?php

namespace Database\Seeders;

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
        $this->call([
            UserSeeder::class,
            StateSeeder::class, 
            CitySeeder::class,
            BlogSeeder::class,
            ExamSeeder::class,
            ExamSectionSeeder::class,
            WorldUniversityRankingSeeder::class,
             AllMiscellaneousDataSeeder::class,
              CommonUniversitySeeder::class,

        ]);
    }
}
