<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EventCategory;

class EventCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'commercial', 'name' => 'Коммерческая аренда', 'color' => '#00C853'],  
            ['slug' => 'preferential', 'name' => 'Льготная аренда', 'color' => '#00BCD4'],  
            ['slug' => 'state_task', 'name' => 'Гос. задание', 'color' => '#000000'],  
            ['slug' => 'other', 'name' => 'Другое', 'color' => '#757575'],  
            ['slug' => 'nhl', 'name' => 'Ночная хоккейная лига', 'color' => '#0000FF'],  
            ['slug' => 'vhl', 'name' => 'ВХЛ', 'color' => '#FF0000'],  
            ['slug' => 'figure_school', 'name' => 'Школа фигурного катания', 'color' => '#FF00FF'],  
            ['slug' => 'hockey_school', 'name' => 'Школа хоккея', 'color' => '#FFEB3B'],  
        ];

        foreach ($categories as $cat) {
            EventCategory::create($cat);
        }
    }
}