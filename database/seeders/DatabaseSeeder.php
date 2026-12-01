<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            BuildingsTableSeeder::class,
            DocumentSeeder::class,
            EventSeeder::class,
            VacancySeeder::class,
            VenueSeeder::class,
        ]);
    }
}