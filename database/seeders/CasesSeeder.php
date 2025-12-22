<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use DB;

class CasesSeeder extends Seeder
{
    public function run()
    {
        // Очистка таблиц перед сидированием
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        \App\Models\Cases\Cases::truncate(); // очищаем таблицу
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        DB::table('case_filter_tags')->truncate();
        DB::table('case_filters')->truncate();
        DB::table('case_recommends')->truncate();
        DB::table('case_tags')->truncate();
        DB::table('case_detail_blocks')->truncate();

        $filters = [
            ['title' => 'По типам работ', 'type' => 'type'],
            ['title' => 'По отраслям', 'type' => 'branch'],
        ];

        foreach ($filters as $filter) {
            $filterId = DB::table('case_filters')->insertGetId([
                'title' => $filter['title'],
                'type' => $filter['type'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $tags = $filter['type'] === 'type'
                ? ['Все', 'Разработка сайта', 'ВТБ кабинет', 'Настройка Битрикс24', 'Техподдержка', 'Интеграции']
                : ['Все', 'E‑commerce & Retail', 'Корпоративные & B2B‑решения', 'Финансы & Fintech', 'Логистика & Транспорт', 'Здравоохранение', 'Образование'];

            foreach ($tags as $tag) {
                DB::table('case_filter_tags')->insert([
                    'case_filter_id' => $filterId,
                    'name' => $tag,
                    'link' => 'all',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $cases = [
            [
                'title' => 'ДомДоктор',
                'slug' => 'domdoctor',
                'img' => 'image1.jpg',
                'active' => 1,
            ],
            [
                'title' => 'MedSchedule',
                'slug' => 'medschedule',
                'img' => 'image2.jpg',
                'active' => 1,
            ],
            [
                'title' => 'FinHub',
                'slug' => 'finhub',
                'img' => 'image3.jpg',
                'active' => 1,
            ],
            [
                'title' => 'AutoHouse',
                'slug' => 'autohouse',
                'img' => 'image4.jpg',
                'active' => 1,
            ],
        ];

        foreach ($cases as $case) {
            $caseId = DB::table('cases')->insertGetId([
                'title' => $case['title'],
                'slug' => $case['slug'],
                'img' => $case['img'],
                'active' => $case['active'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Сидим детали кейса
            DB::table('case_detail_blocks')->insert([
                'case_id' => $caseId,
                'type' => 'text',
                'title' => 'Описание проекта',
                'text' => 'Пример текста описания проекта...',
                'active' => 1,
                'sort' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Сидим теги кейса
            DB::table('case_tags')->insert([
                'case_id' => $caseId,
                'title' => 'Разработка сайта',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Сидим рекомендации
            DB::table('case_recommends')->insert([
                'case_id' => $caseId,
                'text' => 'Пример рекомендации для кейса.',
                'author' => json_encode([
                    'name' => 'Егор Елисеев',
                    'job' => 'Агентство Восход'
                ]),
                'link' => 'PDF-link',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
