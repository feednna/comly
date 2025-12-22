<?php

namespace App\Http\Controllers;

use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ServiceController extends Controller
{
    public function index()
    {
        // Берём все услуги из базы
         $services = Service::where('active', true)->get();
        //$services = Service::active()->get();

        // resourse //

        //dd($services->toResourceCollection());

        // Формируем данные для фронтенда
        $groupTag = [
            'dataMain' => [
                'title' => ['Услуги'],
                'description' => 'Автоматизируем бизнес-процессы, упрощаем продажи, задачи и коммуникации. Внедрим Битрикс24 «под ключ» — от аналитики до обучения команды',
            ],
            'cardServiceData' => $services->map(function($service) {
                return [
                    'title' => $service->title,
                    'url' => $service->url,
                    'img' =>$service->img ? asset($service->img) : null,
                    'active' => (bool) $service->active,
                ];
            })->toArray(),
        ];

        return Inertia::render('services/index', [
            'groupTag' => $groupTag
        ]);
    }
}
