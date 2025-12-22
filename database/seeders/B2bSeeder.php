<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Service;
use App\Models\Services\ServiceAdvantage;
use App\Models\Services\ServiceAccordion;
use App\Models\Services\ServiceAccordionStep;
use App\Models\Services\ServiceTech;
use App\Models\Services\ServiceStandard;
use App\Models\Services\ServicePrice;
use App\Models\Services\ServiceCooperation;
use App\Models\Services\ServiceWwd;
use App\Models\Services\ServiceWwdCase;

class B2bSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Находим услугу B2B
        $b2b = Service::where('url', '/b2b')->first();

        if (!$b2b) {
            throw new \Exception("Service /b2b not found. Run ServiceSeeder first.");
        }

        /*
        |--------------------------------------------------------------------------
        | ADVANTAGES
        |--------------------------------------------------------------------------
        */
        ServiceAdvantage::insert([
            [
                'service_id'  => $b2b->id,
                'title'       => 'Современные технологии',
                'icon'        => 'robot.svg',
                'description' => 'Используем актуальные стеки и инструменты, адаптируем процесс под ваш бизнес',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'service_id'  => $b2b->id,
                'title'       => 'Гибкость под любые сценарии',
                'icon'        => 'gymnastics.svg',
                'description' => 'Разработаем сайт с нуля или обновим текущий под новые цели. Выстроим решение вокруг ваших задач',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | ACCORDION STEPS
        |--------------------------------------------------------------------------
        */
        ServiceAccordionStep::insert([
            [
                'service_id' => $b2b->id,
                'title'      => 'Этап инициации (предпроектное обследование)',
                'content'    => json_encode([
                    "В скором тут что-то появится, пока что просто заглушка"
                ], JSON_UNESCAPED_UNICODE),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => $b2b->id,
                'title'      => 'Настраиваем инфраструктуру',
                'content'    => json_encode([
                    'Разворачиваем GIT-репозиторий',
                    'Подключаем CI/CD',
                    'Создаём тестовый сервер'
                ], JSON_UNESCAPED_UNICODE),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => $b2b->id,
                'title'      => 'Формируем команду',
                'content'    => json_encode([
                    'Выбираем разработчиков, дизайнеров и тестировщиков',
                    'Проводим короткий «штурм»'
                ], JSON_UNESCAPED_UNICODE),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | ACCORDIONS (FAQ)
        |--------------------------------------------------------------------------
        */
        ServiceAccordion::insert([
            [
                'service_id' => $b2b->id,
                'title'      => 'Вы выполняете техническую поддержку по ТЗ от seo-специалистов?',
                'content'    => 'В скором тут что-то появится, пока что просто заглушка',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => $b2b->id,
                'title'      => 'Если мы купили тариф, но у нас нет задач на весь объем, часы переносятся?',
                'content'    => 'Все зависит от выбранного тарифа.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | TECH CARDS
        |--------------------------------------------------------------------------
        */
        ServiceTech::insert([
            [
                'service_id'  => $b2b->id,
                'title'       => 'Backend',
                'tags'        => json_encode(['Node.js', 'PHP', 'Laravel', 'Битрикс', 'OctoberCMS']),
                'description' => null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'service_id'  => $b2b->id,
                'title'       => 'Frontend',
                'tags'        => json_encode(['Node.js']),
                'description' => '*для серверного рендеринга и сервисов',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]
        ]);

        /*
        |--------------------------------------------------------------------------
        | STANDARDS
        |--------------------------------------------------------------------------
        */
        ServiceStandard::insert([
            [
                'service_id' => $b2b->id,
                'text'       => 'Контроль версий',
                'icon'       => 'gitlab.svg',
                'title'      => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => $b2b->id,
                'text'       => 'Собственные серверы и безопасность',
                'title'      => 'Антивирус, резервное копирование, SLA',
                'icon'       => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => $b2b->id,
                'text'       => 'Безопасное хранение паролей',
                'icon'       => 'passwork.svg',
                'title'      => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | PRICES
        |--------------------------------------------------------------------------
        */
        ServicePrice::insert([
            [
                'service_id'  => $b2b->id,
                'title'       => 'Индивидуальная разработка',
                'description' => 'Для проектов со сложной бизнес-логикой.',
                'content'     => json_encode([
                    ['name' => 'Интернет-магазин', 'time' => '4–8 мес.', 'value' => 'от 2 500 000 ₽'],
                    ['name' => 'Корпоративный сайт', 'time' => '3–6 мес.', 'value' => 'от 1 000 000 ₽'],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id'  => $b2b->id,
                'title'       => 'Быстрый старт на 1С-Битрикс',
                'description' => 'Шаблонное решение для быстрого запуска.',
                'content'     => json_encode([
                    ['name' => 'Интернет-магазин', 'time' => '2–4 мес.', 'value' => 'от 700 000 ₽'],
                    ['name' => 'Корпоративный сайт', 'time' => '2–3 мес.', 'value' => 'от 500 000 ₽'],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | COOPERATION
        |--------------------------------------------------------------------------
        */
        ServiceCooperation::insert([
            [
                'service_id' => $b2b->id,
                'title'      => 'TM-модель (Time & Materials)',
                'img'        => 'clock.png',
                'content'    => json_encode([
                    ['title' => 'Принцип', 'description' => ['Ежемесячная плата за трудочасы команды']],
                    ['title' => 'Когда выгоднее', 'description' => ['Если проект сложный и требования могут меняться.']],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => $b2b->id,
                'title'      => 'Фиксированная модель (Fixed-Price)',
                'img'        => 'sun.png',
                'content'    => json_encode([
                    ['title' => 'Принцип', 'description' => ['Фиксированная плата за проект']]
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | WWD (What We Do)
        |--------------------------------------------------------------------------
        */
        $wwd1 = ServiceWwd::create([
            'service_id' => $b2b->id,
            'title'      => 'Интернет-магазин',
            'list'       => json_encode([
                'Создаём не просто магазин, а максимально удобный инструмент для продаж с точки зрения SEO;',
                'Настроим каталог товаров, корзину и методы оплаты;',
                'Создаём ветку в Kaiten и даём к ней доступ;',
                'Обеспечим быструю загрузку страниц, чтобы увеличить конверсию.',
            ])
        ]);

        foreach (range(1, 3) as $i) {
            ServiceWwdCase::create([
                'wwd_id' => $wwd1->id,
                'title' => 'MedSchedule',
                'url'   => '/',
                'img'   => 'wwd1.jpg',
            ]);
        }

        $wwd2 = ServiceWwd::create([
            'service_id' => $b2b->id,
            'title'      => 'Корпоративный сайт',
            'list'       => json_encode([
                'Отразим в интернете ценности и стиль вашей компании;',
                'Привлечём как клиентов, так и потенциальных сотрудников;',
                'Реализуем адаптивный дизайн для любых устройств.',
            ])
        ]);

        foreach (range(1, 3) as $i) {
            ServiceWwdCase::create([
                'wwd_id' => $wwd2->id,
                'title' => 'ДомДоктор',
                'url'   => '/',
                'img'   => 'wwd2.jpg',
            ]);
        }

        $wwd3 = ServiceWwd::create([
            'service_id' => $b2b->id,
            'title'      => 'Личные кабинеты любой сложности',
            'list'       => json_encode([
                'Увеличим средний чек и «время жизни» клиента;',
                'Обеспечим удобную систему заказов и истории покупок;',
                'Создадим конкурентное преимущество в вашей нише.',
            ])
        ]);

        foreach (range(1, 3) as $i) {
            ServiceWwdCase::create([
                'wwd_id' => $wwd3->id,
                'title' => 'FinHub',
                'url'   => '/',
                'img'   => 'wwd3.jpg',
            ]);
        }
    }
}
