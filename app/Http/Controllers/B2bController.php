<?php

namespace App\Http\Controllers;

use App\Models\Services\ServiceAdvantage;
use App\Models\Services\ServiceWwd;
use App\Models\Services\ServiceWwdCase;
use App\Models\Services\ServiceCooperation;
use App\Models\Services\ServiceAccordion;
use App\Models\Services\ServiceAccordionStep;
use App\Models\Services\ServicePrice;
use App\Models\Services\ServiceStandard;
use App\Models\Services\ServiceTech;
use App\Models\Cases\Cases;


use Inertia\Inertia;

class B2bController extends Controller
{
    public function index()
    {
        $advantages = ServiceAdvantage::all()->map(function($adv) {
            return [
                'service_id' => $adv->service_id,
                'title' => $adv->title,
                'icon' => $adv->icon ? asset('storage/' . $adv->icon) : null,
                'description' => $adv->description,
            ];
        });
// dd($advantages);
        $accordionSteps = ServiceAccordionStep::all()->map(function($item) {
            return [
                'data' => [
                    [
                        'title' => $item->title,
                        'content' => explode("\n", $item->content)
                    ]
                ]
            ];
        })->values();

        $accordions = ServiceAccordion::all()->map(function($item) {
            return [
                'title' => $item->title,
                'content' => $item->content
            ];
        });

        $techCards = ServiceTech::all()->map(function($tech) {
            return [
                'service_id' => $tech->service_id,
                'title' => $tech->title,
                'tags' => array_map('trim', explode(',', $tech->tags)),
                'description' => $tech->description
            ];
        });

        $standards = ServiceStandard::all()->map(function($item) {
            return [
                'text' => $item->text,
                'icon' => $item->icon ? asset('storage/' . $item->icon) : null,
                'title' => $item->title ?? null
            ];
        });

        $prices = ServicePrice::all()->map(function($price) {
            return [
                'title' => $price->title,
                'description' => $price->description,
                'content' => $price->content
            ];
        });

        $cooperations = ServiceCooperation::all()->map(function($coop) {
            return [
                'title' => $coop->title,
                'img' => $coop->img ? asset('storage/' . $coop->img) : null,
                'content' => is_string($coop->content) ? json_decode($coop->content, true) : $coop->content,
            ];
        });


        $wwdData = ServiceWwd::all()->map(function($wwd) {
            return [
                'title' => $wwd->title,
                'list' => explode("\n", $wwd->list),
                'cases' => ServiceWwdCase::where('wwd_id', $wwd->id)->get()->map(function($case) {
                    return [
                        'title' => $case->title,
                        'url' => $case->url,
                        'img' => $case->img
                    ];
                })
            ];
        });
        $cardData = Cases::with('tags')->orderBy('sort')->get()->map(function($case) {
            return [
                'title' => $case->title,
                'url' => route('cases.show', $case->slug),
                'img' => $case->img ? asset('storage/' . $case->img) : null,
                'tag' => $case->tags->first()?->title ?? '',
            ];
        })->toArray();

        return Inertia::render('services/b2b', [
            'groupTag' => [
                'dataMain' => [
                    'title' => ['Разработка сайтов', 'и B2B кабинетов'],
                    'description' => 'Разработаем современное интернет-решение,<br>оптимизирующее бизнес-процессы и решающее ваши задачи.',
                    'breadcrumbs' => [
                        'titleMobile' => 'Услуги',
                        'title' => 'Все услуги',
                        'url' => '/services'
                    ]
                ],
                'cardAdvantageSimpleData' => $advantages,
                'accordionStepData' => $accordionSteps,
                'accordionData' => $accordions,
                'cardTechData' => $techCards,
                'cardStandardData' => $standards,
                'cardPriceBigData' => $prices,
                'cardCooperationData' => $cooperations,
                'wwdData' => $wwdData,
            ],
            'cardCaseData' => $cardData
        ]);

    }
}


//namespace App\Http\Controllers;
//
//use App\Models\Services\ServiceAdvantage;
//use App\Models\Services\ServiceWwd;
//use App\Models\Services\ServiceCooperation;
//use App\Models\Services\ServiceAccordion;
//use App\Models\Services\ServiceWwdCase;
//use App\Models\Services\ServicePrice;
//use App\Models\Services\ServiceAccordionStep;
//use App\Models\Services\ServiceStandard;
//use App\Models\Services\ServiceTech;
//
//use Inertia\Inertia;
//
//class B2bController extends Controller
//{
//    public function index()
//    {
//        $advantage = ServiceAdvantage::all();
//
//        $groupTag = [
//            'dataMain' => [
//                'title' => ['Разработка сайтов', 'и B2B кабинетов'],
//                'description' => 'Разработаем современное интернет-решение,<br>оптимизирующее бизнес-процессы и решающее ваши задачи.',
//                'breadcrumbs' => [
//                    'titleMobile' => 'Услуги',
//                    'title' => 'Все услуги',
//                    'url' => '/services'
//                ]
//            ],
//            'cardAdvantageSimpleData' => [
//                [
//                    'title' => $advantage->title,
//                    'icon' => $advantage->icon,
//                    'description' => $advantage->description
//                ],
//                [
//                    'title' => 'Современные технологии',
//                    'icon' => 'robot.svg',
//                    'description' => 'Используем актуальные стеки и инструменты, адаптируем процесс под ваш бизнес'
//                ],
//                [
//                    'title' => 'Гибкость под любые сценарии',
//                    'icon' => 'gymnastics.svg',
//                    'description' => 'Разработаем сайт с нуля или обновим текущий под новые цели. Выстроим решение вокруг ваших задач'
//                ]
//            ],
//            'accordionStepData' => [
//                [
//                    'data' => [
//                        [
//                            'title' => 'Этап инициации (предпроектное обследование)',
//                            'content' => ['В скором тут что-то появится, пока что просто заглушка']
//                        ]
//                    ]
//                ],
//                [
//                    'data' => [
//                        [
//                            'title' => 'Настраиваем инфраструктуру',
//                            'content' => [
//                                'Разворачиваем GIT-репозиторий;',
//                                'Подключаем CI/CD;',
//                                'Создаём тестовый сервер.'
//                            ]
//                        ],
//                        [
//                            'title' => 'Формируем команду',
//                            'content' => [
//                                'Выбираем разработчиков, дизайнеров и тестировщиков;',
//                                'Проводим короткий «штурм».'
//                            ]
//                        ]
//                    ]
//                ]
//            ],
//            'accordionData' => [
//                [
//                    'title' => 'Вы выполняете техническую поддержку по ТЗ от seo-специалистов?',
//                    'content' => 'В скором тут что-то появится, пока что просто заглушка'
//                ],
//                [
//                    'title' => 'Если мы купили тариф, но у нас нет задач на весь объем, часы переносятся?',
//                    'content' => 'Все зависит от выбранного тарифа.'
//                ]
//            ],
//            'cardTechData' => [
//                [
//                    'title' => 'Backend',
//                    'tags' => ['Node.js', 'PHP', 'Laravel', 'Битрикс', 'OctoberCMS']
//                ],
//                [
//                    'title' => 'Frontend',
//                    'tags' => ['Node.js'],
//                    'description' => '*для серверного рендеринга и сервисов'
//                ]
//            ],
//            'cardStandardData' => [
//                ['text' => 'Контроль версий', 'icon' => 'gitlab.svg'],
//                ['text' => 'Собственные серверы и безопасность', 'title' => 'Антивирус, резервное копирование, SLA'],
//                ['text' => 'Безопасное хранение паролей', 'icon' => 'passwork.svg']
//            ],
//            'cardPriceBigData' => [
//                [
//                    'title' => 'Индивидуальная разработка',
//                    'description' => 'Для проектов со сложной бизнес-логикой.',
//                    'content' => [
//                        ['name' => 'Интернет-магазин', 'time' => '4–8 мес.', 'value' => 'от 2 500 000 ₽'],
//                        ['name' => 'Корпоративный сайт', 'time' => '3–6 мес.', 'value' => 'от 1 000 000 ₽']
//                    ]
//                ],
//                [
//                    'title' => 'Быстрый старт на 1С-Битрикс',
//                    'description' => 'Шаблонное решение для быстрого запуска.',
//                    'content' => [
//                        ['name' => 'Интернет-магазин', 'time' => '2–4 мес.', 'value' => 'от 700 000 ₽'],
//                        ['name' => 'Корпоративный сайт', 'time' => '2–3 мес.', 'value' => 'от 500 000 ₽']
//                    ]
//                ]
//            ],
//            'cardCooperationData' => [
//                [
//                    'title' => 'TM-модель (Time & Materials)',
//                    'img' => 'clock.png',
//                    'content' => [
//                        [
//                            'title' => 'Принцип',
//                            'description' => ['Ежемесячная плата за трудочасы команды']
//                        ],
//                        [
//                            'title' => 'Когда выгоднее',
//                            'description' => ['Если проект сложный и требования могут меняться.']
//                        ]
//                    ]
//                ],
//                [
//                    'title' => 'Фиксированная модель (Fixed-Price)',
//                    'img' => 'sun.png',
//                    'content' => [
//                        [
//                            'title' => 'Принцип',
//                            'description' => ['Фиксированная плата за проект']
//                        ]
//                    ]
//                ]
//            ],
//            'wwdData' => [
//                [
//                    'title' => 'Интернет-магазин',
//                    'list' => [
//                        'Создаём не просто магазин, а максимально удобный инструмент для продаж с точки зрения SEO;',
//                        'Настроим каталог товаров, корзину и методы оплаты;',
//                        'Создаём ветку в Kaiten и даём к ней доступ;',
//                        'Обеспечим быструю загрузку страниц, чтобы увеличить конверсию.',
//                    ],
//                    'cases' => [
//                        [
//                            'title' => 'MedSchedule',
//                            'url' => '/',
//                            'img' => 'wwd1.jpg',
//                        ],
//                        [
//                            'title' => 'MedSchedule',
//                            'url' => '/',
//                            'img' => 'wwd1.jpg',
//                        ],
//                        [
//                            'title' => 'MedSchedule',
//                            'url' => '/',
//                            'img' => 'wwd1.jpg',
//                        ],
//                    ],
//                ],
//                [
//                    'title' => 'Корпоративный сайт',
//                    'list' => [
//                        'Отразим в интернете ценности и стиль вашей компании;',
//                        'Привлечём как клиентов, так и потенциальных сотрудников;',
//                        'Реализуем адаптивный дизайн для любых устройств.',
//                    ],
//                    'cases' => [
//                        [
//                            'title' => 'ДомДоктор',
//                            'url' => '/',
//                            'img' => 'wwd2.jpg',
//                        ],
//                        [
//                            'title' => 'ДомДоктор',
//                            'url' => '/',
//                            'img' => 'wwd2.jpg',
//                        ],
//                        [
//                            'title' => 'ДомДоктор',
//                            'url' => '/',
//                            'img' => 'wwd2.jpg',
//                        ],
//                    ],
//                ],
//                [
//                    'title' => 'Личные кабинеты любой сложности',
//                    'list' => [
//                        'Увеличим средний чек и «время жизни» клиента;',
//                        'Обеспечим удобную систему заказов и истории покупок;',
//                        'Создадим конкурентное преимущество в вашей нише.',
//                    ],
//                    'cases' => [
//                        [
//                            'title' => 'FinHub',
//                            'url' => '/',
//                            'img' => 'wwd3.jpg',
//                        ],
//                        [
//                            'title' => 'FinHub',
//                            'url' => '/',
//                            'img' => 'wwd3.jpg',
//                        ],
//                        [
//                            'title' => 'FinHub',
//                            'url' => '/',
//                            'img' => 'wwd3.jpg',
//                        ],
//                    ],
//                ],
//            ],
//        ];
//
//        return Inertia::render('services/b2b', [
//            'groupTag' => $groupTag
//        ]);
//    }
//}

