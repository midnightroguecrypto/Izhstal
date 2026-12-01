<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::truncate();

        $events = [
             
             
             
             
             
             
            ['venue_id' => 1, 'event_date' => '2026-11-16', 'start_time' => '06:45', 'end_time' => '08:15', 'title' => 'Школа фигурного катания', 'type' => 'purple', 'coach_name' => 'Антипина Ю.', 'rank_category' => 'РАЗД 112', 'group_name' => 'Мохначева', 'description' => null],
            ['venue_id' => 1, 'event_date' => '2026-11-16', 'start_time' => '10:00', 'end_time' => '12:00', 'title' => 'Коммерческая аренда', 'type' => 'blue', 'coach_name' => null, 'rank_category' => null, 'group_name' => 'Свободный лед', 'description' => null],
            ['venue_id' => 1, 'event_date' => '2026-11-16', 'start_time' => '15:30', 'end_time' => '17:00', 'title' => 'Школа хоккея', 'type' => 'orange', 'coach_name' => 'Иванов', 'rank_category' => 'РАЗД 111', 'group_name' => 'Джамилов', 'description' => null],
            ['venue_id' => 1, 'event_date' => '2026-11-17', 'start_time' => '07:00', 'end_time' => '09:00', 'title' => 'Гос. задание', 'type' => 'green', 'coach_name' => 'Демиденко', 'rank_category' => 'РАЗД 220', 'group_name' => 'Салимова', 'description' => null],
            ['venue_id' => 1, 'event_date' => '2026-11-17', 'start_time' => '18:00', 'end_time' => '20:00', 'title' => 'Льготная аренда', 'type' => 'cyan', 'coach_name' => null, 'rank_category' => null, 'group_name' => 'Свободный лед', 'description' => null],
            ['venue_id' => 1, 'event_date' => '2026-11-18', 'start_time' => '20:30', 'end_time' => '23:00', 'title' => 'Ночная хоккейная лига', 'type' => 'gray', 'coach_name' => 'НХЛ', 'rank_category' => 'РАЗД 103', 'group_name' => 'Крылья', 'description' => null],

             
             
             
             
             
             
            ['venue_id' => 2, 'event_date' => '2026-11-16', 'start_time' => '09:00', 'end_time' => '11:00', 'title' => 'Адаптивные программы', 'type' => 'cyan', 'coach_name' => 'Петрова', 'rank_category' => null, 'group_name' => 'Группа А', 'description' => null],
            ['venue_id' => 2, 'event_date' => '2026-11-16', 'start_time' => '14:30', 'end_time' => '16:30', 'title' => 'Массовое катание', 'type' => 'blue', 'coach_name' => null, 'rank_category' => null, 'group_name' => 'Свободный лед', 'description' => null],
            ['venue_id' => 2, 'event_date' => '2026-11-17', 'start_time' => '11:30', 'end_time' => '13:30', 'title' => 'Школа фигурного катания', 'type' => 'purple', 'coach_name' => 'Сидорова', 'rank_category' => 'РАЗД 105', 'group_name' => 'Юниоры', 'description' => null],
            ['venue_id' => 2, 'event_date' => '2026-11-18', 'start_time' => '08:30', 'end_time' => '10:30', 'title' => 'Гос. задание', 'type' => 'green', 'coach_name' => 'Иванов', 'rank_category' => null, 'group_name' => 'Сборная', 'description' => null],

             
             
             
             
             
             
            ['venue_id' => 3, 'event_date' => '2026-11-16', 'start_time' => '08:30', 'end_time' => '10:30', 'title' => 'Школа хоккея', 'type' => 'orange', 'coach_name' => 'Кузнецов', 'rank_category' => 'РАЗД 102', 'group_name' => 'Юноши', 'description' => null],
            ['venue_id' => 3, 'event_date' => '2026-11-16', 'start_time' => '19:30', 'end_time' => '21:30', 'title' => 'Ночная хоккейная лига', 'type' => 'gray', 'coach_name' => 'НХЛ', 'rank_category' => 'РАЗД 103', 'group_name' => 'Крылья', 'description' => null],
            ['venue_id' => 3, 'event_date' => '2026-11-17', 'start_time' => '14:30', 'end_time' => '16:30', 'title' => 'Массовое катание', 'type' => 'blue', 'coach_name' => null, 'rank_category' => null, 'group_name' => 'Свободный лед', 'description' => null],
            ['venue_id' => 3, 'event_date' => '2026-11-18', 'start_time' => '09:30', 'end_time' => '11:30', 'title' => 'Школа фигурного катания', 'type' => 'purple', 'coach_name' => 'Федорова', 'rank_category' => 'РАЗД 108', 'group_name' => 'Дети', 'description' => null],

             
             
             
             
            ['venue_id' => 4, 'event_date' => '2026-11-16', 'start_time' => '08:00', 'end_time' => '09:15', 'title' => 'Шарапова', 'type' => 'purple', 'coach_name' => 'Шарапова', 'rank_category' => 'РАЗД 112', 'group_name' => null, 'description' => null],
            ['venue_id' => 4, 'event_date' => '2026-11-17', 'start_time' => '08:30', 'end_time' => '09:45', 'title' => 'Байбородова', 'type' => 'purple', 'coach_name' => 'Байбородова', 'rank_category' => 'РАЗД 112', 'group_name' => null, 'description' => null],
            ['venue_id' => 4, 'event_date' => '2026-11-18', 'start_time' => '09:00', 'end_time' => '10:15', 'title' => 'Шарапова', 'type' => 'purple', 'coach_name' => 'Шарапова', 'rank_category' => 'РАЗД 112', 'group_name' => null, 'description' => null],

             
             
             
             
            ['venue_id' => 5, 'event_date' => '2026-11-16', 'start_time' => '12:00', 'end_time' => '13:00', 'title' => 'Свободное плавание', 'type' => 'blue', 'coach_name' => null, 'rank_category' => null, 'group_name' => null, 'description' => null],
            ['venue_id' => 5, 'event_date' => '2026-11-17', 'start_time' => '12:30', 'end_time' => '13:30', 'title' => 'Свободное плавание', 'type' => 'cyan', 'coach_name' => null, 'rank_category' => null, 'group_name' => null, 'description' => null],
            ['venue_id' => 5, 'event_date' => '2026-11-18', 'start_time' => '13:00', 'end_time' => '14:00', 'title' => 'Свободное плавание', 'type' => 'green', 'coach_name' => null, 'rank_category' => null, 'group_name' => null, 'description' => null],

             
             
             
             
            ['venue_id' => 6, 'event_date' => '2026-11-16', 'start_time' => '07:30', 'end_time' => '08:30', 'title' => 'Свободное плавание', 'type' => 'cyan', 'coach_name' => null, 'rank_category' => null, 'group_name' => null, 'description' => null],
            ['venue_id' => 6, 'event_date' => '2026-11-17', 'start_time' => '08:00', 'end_time' => '09:00', 'title' => 'Свободное плавание', 'type' => 'blue', 'coach_name' => null, 'rank_category' => null, 'group_name' => null, 'description' => null],
            ['venue_id' => 6, 'event_date' => '2026-11-18', 'start_time' => '08:30', 'end_time' => '09:30', 'title' => 'Свободное плавание', 'type' => 'green', 'coach_name' => null, 'rank_category' => null, 'group_name' => null, 'description' => null],

             
             
             
             
            ['venue_id' => 7, 'event_date' => '2026-11-16', 'start_time' => '15:00', 'end_time' => '16:00', 'title' => 'Подача', 'type' => 'orange', 'coach_name' => null, 'rank_category' => null, 'group_name' => null, 'description' => null],
            ['venue_id' => 7, 'event_date' => '2026-11-17', 'start_time' => '15:30', 'end_time' => '16:30', 'title' => 'Подача', 'type' => 'gray', 'coach_name' => null, 'rank_category' => null, 'group_name' => null, 'description' => null],
            ['venue_id' => 7, 'event_date' => '2026-11-18', 'start_time' => '16:00', 'end_time' => '17:00', 'title' => 'Подача', 'type' => 'blue', 'coach_name' => null, 'rank_category' => null, 'group_name' => null, 'description' => null],

             
             
             
             
            ['venue_id' => 8, 'event_date' => '2026-11-16', 'start_time' => '17:00', 'end_time' => '18:15', 'title' => 'Юникс Шутова', 'type' => 'purple', 'coach_name' => 'Юникс Шутова', 'rank_category' => null, 'group_name' => null, 'description' => null],
            ['venue_id' => 8, 'event_date' => '2026-11-17', 'start_time' => '17:30', 'end_time' => '18:45', 'title' => 'Юникс Шутова', 'type' => 'green', 'coach_name' => 'Юникс Шутова', 'rank_category' => null, 'group_name' => null, 'description' => null],
            ['venue_id' => 8, 'event_date' => '2026-11-18', 'start_time' => '18:00', 'end_time' => '19:15', 'title' => 'Юникс Шутова', 'type' => 'cyan', 'coach_name' => 'Юникс Шутова', 'rank_category' => null, 'group_name' => null, 'description' => null],

             
             
             
             
            ['venue_id' => 9, 'event_date' => '2026-11-16', 'start_time' => '18:30', 'end_time' => '20:00', 'title' => 'Золотой Львенок', 'type' => 'green', 'coach_name' => 'Золотой Львенок', 'rank_category' => null, 'group_name' => 'Матвеева Иванова', 'description' => null],
            ['venue_id' => 9, 'event_date' => '2026-11-17', 'start_time' => '19:00', 'end_time' => '20:30', 'title' => 'Золотой Львенок', 'type' => 'orange', 'coach_name' => 'Золотой Львенок', 'rank_category' => null, 'group_name' => 'Матвеева Иванова', 'description' => null],
            ['venue_id' => 9, 'event_date' => '2026-11-18', 'start_time' => '19:30', 'end_time' => '21:00', 'title' => 'Золотой Львенок', 'type' => 'purple', 'coach_name' => 'Золотой Львенок', 'rank_category' => null, 'group_name' => 'Матвеева Иванова', 'description' => null],

             
             
             
             
            ['venue_id' => 10, 'event_date' => '2026-11-16', 'start_time' => '20:30', 'end_time' => '21:45', 'title' => 'Секция Каратэ', 'type' => 'orange', 'coach_name' => 'Сергеев', 'rank_category' => null, 'group_name' => null, 'description' => null],
            ['venue_id' => 10, 'event_date' => '2026-11-17', 'start_time' => '21:00', 'end_time' => '22:15', 'title' => 'Секция Каратэ', 'type' => 'blue', 'coach_name' => 'Сергеев', 'rank_category' => null, 'group_name' => null, 'description' => null],
            ['venue_id' => 10, 'event_date' => '2026-11-18', 'start_time' => '21:30', 'end_time' => '22:45', 'title' => 'Секция Каратэ', 'type' => 'cyan', 'coach_name' => 'Сергеев', 'rank_category' => null, 'group_name' => null, 'description' => null],

             
             
             
             
            ['venue_id' => 11, 'event_date' => '2026-11-16', 'start_time' => '21:00', 'end_time' => '22:30', 'title' => 'Золотой Львенок', 'type' => 'green', 'coach_name' => 'Золотой Львенок', 'rank_category' => null, 'group_name' => null, 'description' => null],
            ['venue_id' => 11, 'event_date' => '2026-11-17', 'start_time' => '21:30', 'end_time' => '23:00', 'title' => 'Золотой Львенок', 'type' => 'gray', 'coach_name' => 'Золотой Львенок', 'rank_category' => null, 'group_name' => null, 'description' => null],
            ['venue_id' => 11, 'event_date' => '2026-11-18', 'start_time' => '22:00', 'end_time' => '23:30', 'title' => 'Золотой Львенок', 'type' => 'orange', 'coach_name' => 'Золотой Львенок', 'rank_category' => null, 'group_name' => null, 'description' => null],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}