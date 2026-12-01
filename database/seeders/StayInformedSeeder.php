<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use App\Models\GalleryItem;

class StayInformedSeeder extends Seeder
{
    public function run(): void
    {
         
        News::create([
            'title' => 'Открытие нового сезона',
            'excerpt' => 'Ледовый дворец «Ижсталь» открывает новый сезон массовых катаний.',
            'published_at' => '2026-11-25',
            'image' => 'img/news/season-open.jpg',
        ]);
        News::create([
            'title' => 'Реконструкция арены',
            'excerpt' => 'Начался очередной этап реконструкции главной арены.',
            'published_at' => '2026-11-20',
            'image' => 'img/news/reconstruction.jpg',
        ]);
        News::create([
            'title' => 'Турнир по фигурному катанию',
            'excerpt' => 'В школе фигурного катания прошёл ежегодный турнир.',
            'published_at' => '2026-11-15',
            'image' => 'img/news/figure-skating.jpg',
        ]);

         
        for ($i = 1; $i <= 8; $i++) {
            GalleryItem::create([
                'image_path' => "img/gallery/photo-{$i}.jpg",
                'caption' => "Фото {$i}",
            ]);
        }
    }
}