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
        $services = Service::where('active', true)->get();
       
        $groupTag = [
            'dataMain' => [
                'title' => ['Услуги'],
                'description' => 'Автоматизируем бизнес-процессы, упрощаем продажи, задачи и коммуникации. Внедрим Битрикс24 «под ключ» — от аналитики до обучения команды',
            ],
            'cardServiceData' => $services->map(function($service) {
                return [
                    'title' => $service->title,
                    'slug' => '/services/' . $service->slug,
                    'img' =>$service->img ? asset($service->img) : null,
                    'active' => (bool) $service->active,
                ];
            })->toArray(),
        ];

        return Inertia::render('services/index', [
            'groupTag' => $groupTag
        ]);
    }

    public function show($slug)
    {
        dd($slug);
        $service = Service::with('advantages', 'accordionSteps', 'accordions', 'techs', 'standards', 'prices', 'cooperations', 'wwdBlocks')->where('slug', $slug)->first();

        $service->advantages = $service->advantages->map(function($advantage) {
            return [
                'title' => $advantage->title,
                'icon' => $advantage->icon ? asset('storage/' . $advantage->icon) : null,
                'description' => $advantage->description,
            ];
        }) ?? [];
        
        
        return Inertia::render('services/show', [
            'service' => $service
        ]);
    }
}
