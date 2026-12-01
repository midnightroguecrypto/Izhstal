<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Building;

class BuildingsTableSeeder extends Seeder
{
    public function run()
    {
        $buildings = [
            [
                'name' => 'Ледовый дворец «Ижсталь»',
                'slug' => 'ld-izhstal',
                'address' => 'г. Ижевск, ул. Удмуртская, 222',
                'description' => 'Ледовый дворец «Ижсталь» был открыт 27 сентября 1971 года. В настоящий момент находится на реконструкции с июня 2022 года.',
                'area' => '12 230,70 кв. м',
                'spectator_capacity' => 3269,
                'arena_size' => '60x30 м',
                'locker_rooms' => 9,
                 
                'features' => [
                    'Ледовая арена 60м * 30м',
                    'Количество зрителей: 3 269',
                    'Тренажерный зал',
                    '9 раздевалок',
                    'Оснащенный медицинский кабинет',
                    'Конференц-зал вместимостью 80 мест',
                    'Спортивное кафе вместимостью 40 мест',
                    'Гараж и складские помещения',
                    'Автотранспорт',
                    'Парковка более 100 машино-мест',
                ],
                'images' => [
                    'img/slider/izhstal/izhstal-_1_.webp',
                    'img/slider/izhstal/izhstal-_2_.webp',
                    'img/slider/izhstal/izhstal-_3_.webp',
                    'img/slider/izhstal/izhstal-_4_.webp',
                    'img/slider/izhstal/izhstal-_5_.webp',
                    'img/slider/izhstal/izhstal-_6_.webp',
                    'img/slider/izhstal/izhstal-_7_.webp',
                    'img/slider/izhstal/izhstal-_8_.webp',
                ],
            ],
            [
                'name' => 'Крытый каток «Олимпиец»',
                'slug' => 'olimpiets',
                'address' => 'г. Ижевск, ул. Удмуртская, 222А',
                'description' => 'Крытый каток «Олимпиец» является домашней ареной для проведения матчей и массовых катаний.',
                'area' => '6 769,9 кв. м',
                'spectator_capacity' => 500,
                'arena_size' => '60x30 м',
                'locker_rooms' => 8,
                'features' => [
                    'Ледовая арена 60м * 30м',
                    'Количество зрителей: 500',
                    '2 хореографических зала',
                    '8 раздевалок',
                    'Оснащенный медицинский кабинет',
                    'Парковка более 20 машино-мест',
                ],
                'images' => [
                    'img/slider/olimp/olimp (1).webp',
                    'img/slider/olimp/olimp (2).webp',
                    'img/slider/olimp/olimp (3).webp',
                    'img/slider/olimp/olimp (4).webp',
                ],
            ],
            [
                'name' => 'Ледовая арена «Можга»',
                'slug' => 'mozhga',
                'address' => 'г. Можга, мкр. Чебершурский, д.3',
                'description' => 'Ледовая арена «Можга» — территория хоккея и новых достижений.',
                'area' => '6 588,9 кв. м',
                'spectator_capacity' => 450,
                'arena_size' => '60x30 м',
                'locker_rooms' => 10,
                'features' => [
                    'Ледовая арена 60м * 30м',
                    'Количество зрителей: 450',
                    'Спортивный зал (100 зрительских мест)',
                    'Зал хореографии вместимостью 25 чел.',
                    'Зал единоборств вместимостью 25 чел.',
                    '10 раздевалок',
                    'Оснащенный медицинский кабинет',
                    'Парковка 100 машино-мест (включая места для маломобильных групп)',
                ],
                'images' => [
                    'img/slider/mozhga/mozhga (1).webp',
                    'img/slider/mozhga/mozhga (2).webp',
                    'img/slider/mozhga/mozhga (3).webp',
                    'img/slider/mozhga/mozhga (4).webp',
                    'img/slider/mozhga/mozhga (5).webp',
                    'img/slider/mozhga/mozhga (6).webp',
                    'img/slider/mozhga/mozhga (7).webp',
                    'img/slider/mozhga/mozhga (8).webp',
                    'img/slider/mozhga/mozhga (9).webp',
                    'img/slider/mozhga/mozhga (10).webp',
                    'img/slider/mozhga/mozhga (11).webp',
                    'img/slider/mozhga/mozhga (12).webp',
                    'img/slider/mozhga/mozhga (13).webp',
                    'img/slider/mozhga/mozhga (14).webp',
                    'img/slider/mozhga/mozhga (15).webp',
                    'img/slider/mozhga/mozhga (16).webp',
                ],
            ],
            [
                'name' => 'ЦАС «Удмуртия»',
                'slug' => 'cas-udmurtia',
                'address' => 'Удмуртская Республика, Завьяловский район, территория СК Чекерил, здание 4',
                'description' => 'Центр адаптивного спорта «Удмуртия» — спортивный комплекс, приспособленный для маломобильных групп населения.',
                'area' => null,
                'spectator_capacity' => null,
                'arena_size' => '56x26 м',
                'locker_rooms' => 3,
                'features' => [
                    'Ледовая арена 56м * 26м',
                    'Хореографический зал 6*5 (вместимость до 5 чел.)',
                    'Тренажерный зал 140 кв.м (20 тренажеров)',
                    'Тренажерный зал для маломобильных групп 75,8 кв.м (14 тренажеров для лиц с ПОДА)',
                    'Бассейн: 4 дорожки по 23 м',
                    '3 раздевалки для переодевания',
                    '1 мобильная раздевалка',
                    '2 раздевалки для бассейна',
                    'Парковка более 10 машино-мест',
                    'Объект приспособлен для маломобильной группы населения',
                ],
                'images' => [
                    'img/slider/CAS UDM/UDM (1).webp',
                    'img/slider/CAS UDM/UDM (2).webp',
                    'img/slider/CAS UDM/UDM (3).webp',
                    'img/slider/CAS UDM/UDM (4).webp',
                    'img/slider/CAS UDM/UDM (5).webp',
                    'img/slider/CAS UDM/UDM (6).webp',
                ],
            ],
        ];

        foreach ($buildings as $buildingData) {
            Building::updateOrCreate(
                ['slug' => $buildingData['slug']], 
                $buildingData
            );
        }
    }
}