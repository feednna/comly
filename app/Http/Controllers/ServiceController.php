<?php

namespace App\Http\Controllers;

use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;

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

use App\Models\Bitrix\Task;
use App\Models\Bitrix\DataMain;
use App\Models\Bitrix\AdvantageSimple;
use App\Models\Bitrix\AdvantageCard;
use App\Models\Bitrix\Price;

use App\Models\Support\SupportDataMain;
use App\Models\Support\SupportAdvantage;
use App\Models\Support\SupportCover;
use App\Models\Support\SupportPrice;
use App\Models\Support\SupportAccordion;
use App\Models\Support\SupportStep;

class ServiceController extends Controller
{
    public function index(): \Inertia\Response
    {
        $services = Service::where('active', true)->get();

        $groupTag = [
            'dataMain' => [
                'title' => ['Услуги'],
                'description' => 'Автоматизируем бизнес-процессы, упрощаем продажи, задачи и коммуникации. Внедрим Битрикс24 «под ключ» — от аналитики до обучения команды',
            ],
            'cardServiceData' => $services->map(function($service) {
                            // dd($service->slug);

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

    /**
     * @param $slug
     * @return \Inertia\Response
     */
    public function show($slug)
    {
       
        $service = Service::with(
            'advantages', 
            'accordionSteps', 
            'accordions', 
            'techs', 
            'standards', 
            'prices', 
            'cooperations', 
            'wwdBlocks',
            'serviceWwdCase',
            'tasks',
            'advantageCard.items',
            'advantageItem',
            'supportAdvantage',
            'supportCover',
            )->where('slug', $slug)->first();

        return Inertia::render('services/show', [
            'service' => $service
        ]);
    }
}
