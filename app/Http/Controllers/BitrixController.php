<?php
namespace App\Http\Controllers;

use App\Models\Bitrix\Task;
use App\Models\Cases\Cases;
use Inertia\Inertia;
use App\Models\Bitrix\DataMain;
use App\Models\Bitrix\AdvantageSimple;
use App\Models\Bitrix\AdvantageCard;
use App\Models\Bitrix\Price;

class BitrixController extends Controller
{
    public function index()
    {
        $dataMain = DataMain::first();
        $dataMainArray = $dataMain ? [
            'title' => array_filter((array) $dataMain->title),
            'description' => $dataMain->description,
            'breadcrumbs' => [
                'titleMobile' => $dataMain->breadcrumbs_title_mobile ?? 'Услуги',
                'title' => $dataMain->breadcrumbs_title ?? 'Все услуги',
                'url' => $dataMain->breadcrumbs_url ?? '/services',
            ],
        ] : [
            'title' => ['Разработка сайтов', 'и B2B кабинетов'],
            'description' => 'Разработаем современное интернет-решение,<br>оптимизирующее бизнес-процессы и решающее ваши задачи.',
            'breadcrumbs' => [
                'titleMobile' => 'Услуги',
                'title' => 'Все услуги',
                'url' => '/services',
            ],
        ];


    // Преимущества простые — сортировка по id
    $cardAdvantageSimpleData = AdvantageSimple::orderBy('id')->get()->map(function($adv){
        return [
            'title' => $adv->title,
            'icon' => $adv->icon ? asset('storage/' . $adv->icon) : null,
        ];
    })->toArray();

    // Преимущества карточки с группировкой — сортировка по order есть
    $cards = AdvantageCard::with('items')->orderBy('group_id')->orderBy('order')->get();
    $groupedCards = $cards->groupBy('group_id')->map(function($group){
        return $group->map(function($card){
            return [
                'image' => $card->image ? asset('storage/' . $card->image) : null,
                'title' => $card->title,
                'icon' => $card->icon ? asset('storage/' . $card->icon) : null,
                'items' => $card->items->map(fn($it) => $it->value)->toArray(),
            ];
        })->toArray();
    })->toArray();
    $cardAdvantageData = array_values($groupedCards);
        $cardTaskData = Task::orderBy('id')->get()->map(function($t){
            return [
                'title' => $t->title,
                'description' => $t->description,
                ];
        })->toArray();

    // Цены — сортировка по id
    $cardPriceData = Price::orderBy('id')->get()->map(function($p){
        return [
            'title' => $p->title,
            'time' => $p->time,
            'value' => $p->value,
        ];
    })->toArray();

        $cardData = Cases::with('tags')->orderBy('sort')->get()->map(function($case) {
            return [
                'title' => $case->title,
                'url' => route('cases.show', $case->slug),
                'img' => $case->img ? asset('storage/' . $case->img) : null,
                'tag' => $case->tags->first()?->title ?? '',
            ];
        })->toArray();

    $groupTag = [
        'dataMain' => $dataMainArray,
        'cardAdvantageSimpleData' => $cardAdvantageSimpleData,
        'cardAdvantageData' => $cardAdvantageData,
        'cardPriceData' => $cardPriceData,
        'cardTaskData' => $cardTaskData,
    ];

    return Inertia::render('services/bitrix', [
        'groupTag' => $groupTag,
        'cardCaseData' => $cardData
    ]);
}


}


//namespace App\Http\Controllers;
//
//use Inertia\Inertia;
//use Illuminate\Http\Request;
//
//class BitrixController extends Controller
//{
//    public function index()
//    {
//        $advantages = ServiceAdvantage::all()->map(function($adv) {
//
//            $groupTag = [
//            'dataMain' => [
//                'title' => ['Внедрение Битрикс24'],
//                'description' => 'Автоматизируем бизнес-процессы, упрощаем продажи, задачи и<br>коммуникации. Внедрим Битрикс24 «под ключ» — от аналитики до обучения команды.',
//                'breadcrumbs' => [
//                    'titleMobile' => 'Услуги',
//                    'title' => 'Все услуги',
//                    'url' => '/services'
//                ]
//            ],
//            'cardAdvantageSimpleData' => [
//                [
//                    'title' => 'Официальный партнёр 1С-Битрикс и сертифицированные специалисты',
//                    'icon' => 'license.svg'
//                ],
//                [
//                    'title' => 'Опыт внедрения в компаниях от 10 до 1000 сотрудников',
//                    'icon' => 'group.svg'
//                ],
//                [
//                    'title' => 'Полная документация: техзадания, акты, инструкции',
//                    'icon' => 'docs.svg'
//                ]
//            ],
//            'cardAdvantageData' => [
//                [
//                    [
//                        'image' => 'adv-first.png',
//                        'title' => 'Облачная версия Битрикс24',
//                        'items' => [
//                            'Быстрый запуск, нет трат на сервер, автоматические обновления'
//                        ]
//                    ],
//                    [
//                        'title' => 'Когда подходит',
//                        'items' => [
//                            'Если нужна быстрая настройка: никаких серверов, лицензии и сложного администрирования;',
//                            'Когда штатная функциональность CRM и деловая коммуникация (чат, звонки, задачи) важнее кастомизации;',
//                            'Для компаний до 200–300 сотрудников, готовых работать «из коробки» и дополнять стандартным функционалом.'
//                        ]
//                    ],
//                    [
//                        'title' => 'Что делаем',
//                        'items' => [
//                            'Анализ и проектирование – интервью с ключевыми сотрудниками, анализ текущих бизнес-процессов;',
//                            'Настройка CRM и автоматизация – создаём воронки, настраиваем роботов, прописываем триггеры;',
//                            'Интеграции «из коробки» – телефония, e-mail, мессенджеры, лендинги, 1С (API);',
//                            'Обучение и сопровождение – онлайн-сессии, инструкции, поддержка по тикетам или абонентскому договору с SLA.'
//                        ]
//                    ]
//                ],
//                [
//                    [
//                        'image' => 'adv-second.png',
//                        'title' => 'Коробочная версия Битрикс24',
//                        'items' => [
//                            'Полная свобода настроек, гибкость под любые требования'
//                        ]
//                    ],
//                    [
//                        'title' => 'Когда подходит',
//                        'items' => [
//                            'Если важны строгий контроль данных и собственная инфраструктура (данные — не в чужом облаке);',
//                            'Когда требуется глубокая кастомизация: свои модули, сложная интеграция с внутренними системами (ERP, 1С, документооборот);',
//                            'Для крупных компаний (от 200 сотрудников), которым нужно масштабируемое решение с собственной ИТслужбой.'
//                        ]
//                    ],
//                    [
//                        'title' => 'Что делаем',
//                        'items' => [
//                            'Подбор инфраструктуры – консультации по лицензиям, хостингу, резервному копированию;',
//                            'Установка и оптимизация – разворачиваем Битрикс24 на вашем сервере или в частном облаке, настраиваем кеширование и модули;',
//                            'Глубокие интеграции – 1С, ERP, внутренние сервисы, REST-приложения;',
//                            'Разработка и кастомизация – пишем собственные бизнес-процессы, отчёты, интерфейсы, настраиваем корпоративный стиль;',
//                            'Миграция данных и бэкапы – переносим информацию из других CRM и Excel, настраиваем регулярные резервные копии и мониторинг'
//                        ]
//                    ]
//                ]
//            ],
//            'cardPriceData' => [
//                ['title' => 'Аудит и проектирование', 'time' => 'от 3 рабочих дней', 'value' => 'от 30 000 ₽'],
//                ['title' => 'Внедрение облачной версии', 'time' => '10-30 рабочих дней', 'value' => 'от 70 000 ₽'],
//                ['title' => 'Внедрение коробочной версии', 'time' => 'от 15 рабочих дней', 'value' => 'от 150 000 ₽'],
//                ['title' => 'Кастомизация под бизнес-процессы', 'time' => 'Индивидуальный расчет', 'value' => 'от 50 000 ₽'],
//                ['title' => 'Интеграции (1С, телефония и др.)', 'time' => 'Индивидуальный расчет', 'value' => 'от 30 000 ₽'],
//                ['title' => 'Обучение сотрудников', 'time' => 'Индивидуальный расчет', 'value' => 'от 20 000 ₽'],
//                ['title' => 'Абонентское сопровождение', 'time' => 'Индивидуальный расчет', 'value' => 'от 30 000 ₽ / мес']
//            ],
//            'cardTaskData' => [
//                ['title' => 'Автоматизируем повторяющиеся процессы', 'description' => 'Заявки, счета, договора, оплаты и рассылки'],
//                ['title' => 'Объединяем каналы связи в 1 окне', 'description' => 'Заявки, счета, договора, оплаты и рассылки'],
//                ['title' => 'Улучшаем управляемость продаж', 'description' => 'CRM показывает этап сделки и ответственного менеджера'],
//                ['title' => 'Устраняем «человеческий фактор»', 'description' => 'Задачи, напоминания и документы создаются автоматически'],
//                ['title' => 'Ускоряем адаптацию новых сотрудников', 'description' => 'Стандартизируем, автоматизируем и документируем процессы'],
//                ['title' => 'Создаем единое рабочее пространство', 'description' => 'Календарь, задачи, документы и клиентская база работают синхронно и в одном интерфейсе']
//            ]
//        ];
//
//        return Inertia::render('services/bitrix', [
//            'groupTag' => $groupTag
//        ]);
//    }
//}
