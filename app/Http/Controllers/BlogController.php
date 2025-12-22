<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class BlogController extends Controller
{
    public function index()
    {
        $groupTag = [
            ['name' => 'Все 47', 'link' => 'all', 'active' => true],
            ['name' => 'Статьи 27', 'link' => 'post'],
            ['name' => 'Мероприятия 20', 'link' => 'event'],
        ];

        $dataMain = [
            'title' => ['Блог'],
        ];

        $cardData = [
            [
                'event' => false,
                'types' => 'Статьи • Брендинг',
                'image' => asset('images/blog/image1.jpg'),
                'title' => 'SIEM - Проактивная борьба...',
                'url' => '/',
                'name' => 'Егор Елисеев',
                'description' => '17 июля 2025',
            ],
            [
                'event' => true,
                'types' => 'мероприятие',
                'image' => asset('images/blog/image2.jpg'),
                'title' => 'Фестиваль IT разработки',
                'url' => '/',
                'name' => '12 июля 18:00',
                'online' => true,
            ],
            // добавляй остальные карточки сюда
        ];

        return Inertia::render('blog/index', [
            'groupTag' => $groupTag,
            'dataMain' => $dataMain,
            'cardData' => $cardData,
        ]);
    }
}
