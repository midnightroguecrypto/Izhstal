<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Venue;
use App\Models\Event;
use Illuminate\Support\Facades\DB;

class VenueSeeder extends Seeder
{
    public function run(): void
    {
         
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Event::truncate();
        Venue::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $venues = [
             
            ['name' => 'Крытый каток «ОЛИМПИЕЦ»', 'slug' => 'olimpiec', 'address' => 'Ижевск, ул. Удмуртская, 222А'],
            ['name' => 'Центр адаптивного спорта «УДМУРТИЯ»', 'slug' => 'udmurtia', 'address' => 'Ижевск, ул. Ленина, 1'],
            ['name' => 'Ледовая арена «МОЖГА»', 'slug' => 'mozhga', 'address' => 'Можга, ул. Спортивная, 5'],
            ['name' => 'Хореографический зал в КК «Олимпиец»', 'slug' => 'olimpiec-choreo', 'address' => 'Ижевск, ул. Удмуртская, 222А'],
            
             
            ['name' => 'Зал ОФП в КК «Олимпиец»', 'slug' => 'olimpiec-ofp', 'address' => 'Ижевск, ул. Удмуртская, 222А'],
            ['name' => 'Бассейн в ЦАС «Удмуртия»', 'slug' => 'udmurtia-pool', 'address' => 'Ижевск, ул. Ленина, 1'],
            ['name' => 'Тренажерный зал в ЦАС «Удмуртия»', 'slug' => 'udmurtia-gym', 'address' => 'Ижевск, ул. Ленина, 1'],
            ['name' => 'Хореографический зал в ЦАС «Удмуртия»', 'slug' => 'udmurtia-choreo', 'address' => 'Ижевск, ул. Ленина, 1'],
            
             
            ['name' => 'Зал хореографии в ЛА «Можга»', 'slug' => 'mozhga-choreo', 'address' => 'Можга, ул. Спортивная, 5'],
            ['name' => 'Зал единоборств в ЛА «Можга»', 'slug' => 'mozhga-martial', 'address' => 'Можга, ул. Спортивная, 5'],
            ['name' => 'Спортивный зал в ЛА «Можга»', 'slug' => 'mozhga-sport', 'address' => 'Можга, ул. Спортивная, 5'],
        ];

        foreach ($venues as $venue) {
            Venue::create($venue);
        }
    }
}