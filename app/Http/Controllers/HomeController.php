<?php

namespace App\Http\Controllers;

use App\Models\Home\HomeSecond;
use App\Models\Home\HomeClient;
use App\Models\Home\HomeNews;
use App\Models\Home\HomeNewsSetting;
use App\Models\Service;
use App\Models\Cases\Cases;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        // Блок "Мы — профи..."
        $second = HomeSecond::first();

        // Услуги
        $services = Service::where('active', true)->get();

        // Кейсы (4 шт. как в макете)
        $cases = Cases::with('tags')
            ->orderBy('sort')
            ->take(4)
            ->get();
        $news = HomeNews::with('tags')
            ->orderBy('sort')
            ->take(3) // если нужно ограничение
            ->get();

        $newsSetting = HomeNewsSetting::first();

        // Клиенты
        $clients = HomeClient::get();
//        dd([
//            'second' => $second,
//            'services' => $services,
//            'cases' => $cases,
//            'clients' => $clients,
//        ]);

        return Inertia::render('index', [
            'groupTag' => [
                'second' => $second ? [
                    'lines'      => $second->lines,
                    'linesMob'   => $second->lines_mob,
                    'digitPng'   => $second->digit_png_url,
                    'digitSvg'   => $second->digit_svg_url,
                ] : null,

                'services' => $services->map(function ($s) {
                    return [
                        'title' => $s->title,
                        'url'   => $s->url,
                        'img'   => $s->img ? asset($s->img) : null,
                    ];
                }),

                'cases' => [
                    'title' => 'Наши кейсы',
                    'subtitle' => 'То, что мы сделали',
                    'buttonText' => 'Смотреть все',
                    'buttonLink' => route('cases.index'),

                    'cards' => $cases->map(function ($c) {
                        return [
                            'title' => $c->title,
                            'name'  => $c->name,
                            'url'   => route('cases.show', $c->slug),
                            'img'   => asset('storage/' . $c->img),
                            'tags'  => $c->tags->map(fn($t) => [
                                'title' => $t->title,
                                'url'   => $t->url,
                            ]),
                        ];
                    }),
                ],

                'news' => [
                    'title' => $newsSetting->title ?? '',
                    'buttonText' => $newsSetting->button_text ?? '',
                    'buttonLink' => $newsSetting->button_link ?? '',
                    'cards' => $news->map(function ($n) {
                        return [
                            'title' => $n->title,
                            'date'  => $n->date,
                            'img'   => asset('storage/' . $n->img),
                            'url'   => $n->url,
                            'tags'  => $n->tags->map(fn($t) => [
                                'title' => $t->title,
                                'green' => $t->green,
                            ]),
                        ];
                    }),
                ],
                'clients' => $clients->map(fn($c) => [
                    'title' => $c->title,
                    'icon' => asset('storage/' . $c->svg),
                ]),
            ]
        ]);

    }
}
