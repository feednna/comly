<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Partners\DataMain;
use App\Models\Partners\CardBlueData;
use App\Models\Partners\AccordionData;
use App\Models\Partners\CardSubcontractData;
use App\Models\Partners\RecData;
use App\Models\Partners\PartFirstData;
use App\Models\Partners\PartSecondData;

class PartnersSeeder extends Seeder
{
    public function run(): void
    {
        // 1. DataMain
        DataMain::create([
            'title' => 'Партнёрам',
            'description' => 'Мы представлены в каталоге сетевых агентств, где нас рекомендуют как надёжного партнера',
        ]);

        // 2. CardBlueData
        $cardBlueData = [
            ['title' => 'Вы ведёте клиента по SEO и вам постоянно нужны доработки сайта (у нас есть тариф по поддержке проектов)'],
            ['title' => 'Вы разрабатываете дизайн-проекты, но вам нужен надежный подрядчик на следующие этапы (делаем верстку и программирование)'],
            ['title' => 'Вы разрабатываете бренд стратегии, и вам нужна команда для реализации web-задач для заказчика'],
            ['title' => 'Вы ведете Я.Директ и SMM, а заказчику нужно разработать или доработать сайт для повышения конверсии'],
        ];

        foreach ($cardBlueData as $item) {
            CardBlueData::create($item);
        }

        // 3. AccordionData
        $accordionData = [
            ['title' => 'Вы выполняете техническую поддержку по ТЗ от seo-специалистов?', 'content' => 'В скором тут что-то появится, пока что просто заглушка'],
            ['title' => 'Если мы купили тариф, но у нас нет задач на весь объем, часы переносятся?', 'content' => 'Все зависит от выбранного тарифа. На более дорогих тарифах часы переносятся, а на более простых нет.'],
            ['title' => 'Какие специалисты у вас есть для технической поддержки?', 'content' => 'В скором тут что-то появится, пока что просто заглушка'],
            ['title' => 'В каком техническом стеке вы работаете?', 'content' => 'В скором тут что-то появится, пока что просто заглушка'],
        ];

        foreach ($accordionData as $item) {
            AccordionData::create($item);
        }

        // 4. CardSubcontractData
        $cardSubcontractData = [
            ['title' => 'Усиливаем команду', 'description' => 'Берём на себя разработку и техническую реализацию, если ваша команда нуждается в расширении developer-компетенций', 'image' => 'task1.jpg'],
            ['title' => 'Ведем прозрачную отчетность', 'description' => 'Готовим чёткое ТЗ, обеспечиваем прозрачное ценообразование и соблюдаем ваши стандарты качества', 'image' => 'task2.jpg'],
            ['title' => 'Закрываем полный цикл', 'description' => 'Вы передаёте нам задачи (верстка, backend, интеграции) — мы закрываем их «под ключ», а вы сохраняете контроль над проектом', 'image' => 'task3.jpg'],
        ];

        foreach ($cardSubcontractData as $item) {
            CardSubcontractData::create($item);
        }

        // 5. RecData
        $recData = [
            [
                'text' => '«Особенно ценю их подход к обучению сотрудников: после запуска системы они провели серию тренингов, и наша <span>команда быстро освоилась.</span> Всю документацию дали «<span>под ключ</span>», а доступы хранят в зашифрованном виде — это <span>внушает доверие</span>...»',
                'author_name' => 'Егор Елисеев',
                'author_job' => 'Агентство Восход',
                'link' => 'PDF-link'
            ],
            [
                'text' => '«Особенно ценю их подход к обучению сотрудников: после запуска системы они провели серию тренингов, и наша <span>команда быстро освоилась.</span> Всю документацию дали «<span>под ключ</span>», а доступы хранят в зашифрованном виде — это <span>внушает доверие</span>...»',
                'author_name' => 'Егор Елисеев',
                'author_job' => 'Агентство Восход',
                'link' => 'PDF-link'
            ],
            [
                'text' => '«Перешли к этим ребятам после неудачного опыта с другим подрядчиком. Они сразу предложили обходные пути, используя <span>актуальные технологии</span>, и сделали <span>запуск</span> CRM-системы <span>за 3 недели</span>, хотя ожидали минимум месяц. Поддержка работает <span>без сбоев</span>, а любые доработки закрываются в течение дня.»',
                'author_name' => 'Ирина Петрова',
                'author_job' => 'Agima',
                'link' => 'PDF-link'
            ],
            [
                'text' => '«Понравилось что ценообразование всегда было прозрачным: на каждом этапе мы видели детали сметы и <span>понимали, за что платим.</span> Команда оперативно реагировала на все запросы, а отчетность по выполненным задачам приходила еженедельно <span>без лишних вопросов.</span>»',
                'author_name' => 'Евгений Фермаченв',
                'author_job' => 'Brave',
                'link' => 'PDF-link'
            ],
        ];

        foreach ($recData as $item) {
            RecData::create($item);
        }

        // 6. PartFirstData
        $partFirstData = [
            ['data' => 'div.svg', 'svg' => true], ['data' => 'ranx.svg', 'svg' => true], ['data' => 'oct.png', 'svg' => false],
            ['data' => 'fred.svg', 'svg' => true], ['data' => 'runect.svg', 'svg' => true], ['data' => 'code-studio-logo.svg', 'svg' => true],
            ['data' => 'div.svg', 'svg' => true], ['data' => 'ranx.svg', 'svg' => true], ['data' => 'oct.png', 'svg' => false],
            ['data' => 'fred.svg', 'svg' => true], ['data' => 'runect.svg', 'svg' => true], ['data' => 'code-studio-logo.svg', 'svg' => true],
        ];

        foreach ($partFirstData as $item) {
            PartFirstData::create($item);
        }

        // 7. PartSecondData
        $partSecondData = [
            ['data' => 'fred.svg', 'svg' => true], ['data' => 'ohmybrand.svg', 'svg' => true], ['data' => 'toltol.svg', 'svg' => true],
            ['data' => 'fred.svg', 'svg' => true], ['data' => 'ohmybrand.svg', 'svg' => true], ['data' => 'toltol.svg', 'svg' => true],
        ];

        foreach ($partSecondData as $item) {
            PartSecondData::create($item);
        }
    }
}
