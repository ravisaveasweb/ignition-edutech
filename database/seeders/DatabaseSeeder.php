<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\RecognitionAuthoritySeeder;
use Database\Seeders\UniversityRecognitionSeeder;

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
            RecognitionAuthoritySeeder::class,
            UniversityRecognitionSeeder::class,

        ]);
    }
}
