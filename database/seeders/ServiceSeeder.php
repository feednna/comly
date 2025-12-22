<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Разработка сайтов <br>и B2B кабинетов',
                'url' => '/b2b',
                'img' => 'images/icons/service1.png',
                'active' => true
            ],
            [
                'title' => 'Настройка <br>Битрикс 24',
                'url' => '/bitrix',
                'img' => 'images/icons/service2.png',
                'active' => true
            ],
            [
                'title' => 'Техническая<br>поддержка',
                'url' => '/technical-support',
                'img' => 'images/icons/service3.png',
                'active' => true
            ],
            [
                'title' => 'Интеграции<br>{скоро}',
                'url' => '/integrations',
                'img' => 'images/icons/service4.png',
                'active' => false
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
