<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutPage;
use App\Models\Advantage;
use App\Models\TeamMember;
use App\Models\Partner;
use App\Models\Award;
use App\Models\Recommend;

class AboutSeeder extends Seeder
{
    public function run(): void
    {
        AboutPage::truncate();
        AboutPage::create([
            'title' => 'О компании',
            'text' => 'Мы убеждены, что правильная разработка должна решать конкретные задачи, а не просто использовать «модные» технологии.<br><br>С самого начала мы сосредоточили силы именно на программных решениях, выстроили собственный стандарт качества и продолжаем расти как узкопрофильная команда экспертов.',
        ]);

        Advantage::truncate();
        Advantage::create([
            [
                'title' => 'Эффективность',
                'items' => json_encode([
                    'Перед каждым проектом проводим консалтинг бизнес-процессов;',
                    'Всегда применяем только современные и актуальные решения'
                ]),
                'icon' => 'images/icons/monitoring.svg',
                'image' => 'images/icons/team-card-img.png',
            ],
            [
                'title' => 'Постоянное развитие',
                'items' => json_encode([
                    'У нас есть внутренние стандарты подготовки специалистов, и мы консультируем вас по найму;',
                    'Собрали команду профессионалов с многолетним опытом;',
                    'Организуем профильные мероприятия и выступаем на IT-конференциях;',
                    'Отслеживаем тренды и стандарты отрасли, чтобы вы всегда получали лучшее.'
                ]),
                'icon' => 'images/icons/rocket.svg',
                'image' => '',
            ],
            [
                'title' => 'Открытость и прозрачность',
                'items' => json_encode([
                    'Готовим детальное коммерческое предложение с понятным ценообразованием;',
                    'Честно сообщаем, если привлекаем сторонних подрядчиков;',
                    'Обучаем клиентов: вы всегда точно знаете, как работает ваш IT-продукт.'
                ]),
                'icon' => 'images/icons/lock.svg',
                'image' => '',
            ],
        ]);

        TeamMember::truncate();
        $team = [
            ['image' => 'images/icons/men2.jpg', 'name' => 'Воронцов Рустам', 'position' => 'Тут название должности'],
            ['image' => 'images/icons/men1.jpg', 'name' => 'Кунгуров Станислав', 'position' => 'Тут название должности'],
            ['image' => 'images/icons/men3.jpg', 'name' => 'Шамиль Дадаев', 'position' => 'Тут название должности'],
            ['image' => 'images/icons/men4.jpg', 'name' => 'Алла Игнатенко', 'position' => 'Тут название должности'],
            ['image' => 'images/icons/men1.jpg', 'name' => 'Воронцов Рустам', 'position' => 'Тут название должности'],
            ['image' => 'images/icons/men2.jpg', 'name' => 'Кунгуров Станислав', 'position' => 'Тут название должности'],
            ['image' => 'images/icons/men3.jpg', 'name' => 'Шамиль Дадаев', 'position' => 'Тут название должности'],
            ['image' => 'images/icons/men4.jpg', 'name' => 'Алла Игнатенко', 'position' => 'Тут название должности'],
        ];
        TeamMember::create($team);

        Partner::truncate();
        Partner::create([
            ['image' => 'images/icons/bitrix.png', 'title' => 'Золотой сертификат Битрикс 24', 'link' => '/'],
            ['image' => 'images/icons/aspro.png', 'title' => 'Проверенный партнёр АСПРО', 'link' => '/'],
        ]);

        Award::truncate();
        $awards = [
            ['preview' => 'images/icons/awards-1.jpg', 'image' => 'images/icons/awards-1.jpg'],
            ['preview' => 'images/icons/awards-2.jpg', 'image' => 'images/icons/awards-2.jpg'],
            ['preview' => 'images/icons/awards-3.jpg', 'image' => 'images/icons/awards-3.jpg'],
            ['preview' => 'images/icons/awards-4.jpg', 'image' => 'images/icons/awards-4.jpg'],
            ['preview' => 'images/icons/awards-5.jpg', 'image' => 'images/icons/awards-5.jpg'],
            ['preview' => 'images/icons/awards-6.jpg', 'image' => 'images/icons/awards-6.jpg'],
        ];
        Award::create($awards);

        Recommend::truncate();
        Recommend::create([
            [
                'text' => '«Особенно ценю их подход к обучению сотрудников... <span>внушает доверие</span>...»',
                'author_name' => 'Егор Елисеев',
                'author_job' => 'Агентство Восход',
                'link' => 'PDF-link'
            ],
            [
                'text' => '«Перешли к этим ребятам после неудачного опыта... <span>без сбоев</span>...»',
                'author_name' => 'Ирина Петрова',
                'author_job' => 'Agima',
                'link' => 'PDF-link'
            ],
            [
                'text' => '«Понравилось что ценообразование всегда было прозрачным... <span>без лишних вопросов.</span>»',
                'author_name' => 'Евгений Фермаченв',
                'author_job' => 'Brave',
                'link' => 'PDF-link'
            ],
            [
                'text' => '«Особенно ценю их подход к обучению сотрудников... <span>внушает доверие</span>...»',
                'author_name' => 'Егор Елисеев',
                'author_job' => 'Агентство Восход',
                'link' => 'PDF-link'
            ],
            [
                'text' => '«Перешли к этим ребятам после неудачного опыта... <span>без сбоев</span>...»',
                'author_name' => 'Ирина Петрова',
                'author_job' => 'Agima',
                'link' => 'PDF-link'
            ],
            [
                'text' => '«Понравилось что ценообразование всегда было прозрачным... <span>без лишних вопросов.</span>»',
                'author_name' => 'Евгений Фермаченв',
                'author_job' => 'Brave',
                'link' => 'PDF-link'
            ],
        ]);
    }
}
