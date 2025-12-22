<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Home\HomeSecond;
use App\Models\Home\HomeClient;
use App\Models\Home\HomeNews;
use App\Models\Home\HomeNewsTag;
use App\Models\Home\HomeNewsSetting;

class HomeSeeder extends Seeder
{
    public function run()
    {
        // HomeSecond
        HomeSecond::create([
            'lines' => [
                'Мы — профи в своем деле',
                'и знаем о сфере IT больше,',
                'чем просто «достаточно».'
            ],
            'lines_mob' => [
                'Мы — профи в',
                'своем деле',
                'и знаем о сфере',
                'IT больше, чем',
                'просто',
                '«достаточно».'
            ],
            'digit_png' => 'images/icons/300.png',
            'digit_svg' => 'images/icons/300.svg',
        ]);

        // Клиенты
        $icons = [
            'images/icons/sberbank.svg',
            'images/icons/lukoil.svg',
            'images/icons/vtb.svg',
            'images/icons/alpha.svg',
            'images/icons/gazprom.svg',
            'images/icons/ozon.svg',
        ];

        foreach ($icons as $i => $svg) {
            HomeClient::create([
                'title' => null,
                'svg'   => $svg,
                'sort'  => $i,
            ]);
        }

        // Настройки блока новостей
        HomeNewsSetting::create([
            'title' => 'Новое в блоге',
            'button_text' => 'Все новости и статьи',
            'button_link' => '/blog'
        ]);

        // Новости
        $news = [
            [
                'title' => 'SIEM - Проактивная борьба с киберугрозами и мониторинг безопасности инфраструктуры',
                'date'  => '22 Июн',
                'img'   => 'images/icons/news-preview.jpg',
                'url'   => '/',
                'tags'  => [
                    ['title' => 'Статьи', 'green' => false]
                ],
            ],
            [
                'title' => 'Фестиваль IT разработки',
                'date'  => '01 Июл - 07 Июл',
                'img'   => 'images/icons/news-preview.jpg',
                'url'   => '/',
                'tags'  => [
                    ['title' => 'Мероприятия', 'green' => false],
                    ['title' => 'Петропавловск-Камчатский', 'green' => true]
                ],
            ],
            [
                'title' => 'Разработка сайта и техподдержка онлайн-магазина для здоровья',
                'date'  => '16 Июня',
                'img'   => 'images/icons/news-preview.jpg',
                'url'   => '/',
                'tags'  => [
                    ['title' => 'Статьи', 'green' => false]
                ],
            ],
            [
                'title' => 'Преобразование речи в текст с GPT Sentiment Analysis',
                'date'  => '10 Июня',
                'img'   => 'images/icons/news-preview.jpg',
                'url'   => '/',
                'tags'  => [
                    ['title' => 'Статьи', 'green' => false]
                ],
            ],
        ];

        foreach ($news as $n) {
            $newsModel = HomeNews::create([
                'title' => $n['title'],
                'date'  => $n['date'],
                'img'   => $n['img'],
                'url'   => $n['url'],
            ]);

            foreach ($n['tags'] as $tag) {
                HomeNewsTag::create([
                    'news_id' => $newsModel->id,
                    'title'   => $tag['title'],
                    'green'   => $tag['green'],
                ]);
            }
        }
    }
}
