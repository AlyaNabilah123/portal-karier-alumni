<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            StudyProgramSeeder::class,
            JobVacancySeeder::class,
            AlumniSeeder::class,
            PostSeeder::class,
            FacilitySeeder::class,
            PageSeeder::class,
        ]);
    }
}
