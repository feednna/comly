<?php

namespace App\Http\Controllers;

use App\Models\Bitrix\AdvantageSimple;
use Illuminate\Http\Request;
use Inertia\Inertia;

use App\Models\Partners\{
    DataMain,
    CardBlueData,
    AccordionData,
    CardSubcontractData,
    RecData,
    PartFirstData,
    PartSecondData
};

class PartnersController extends Controller
{
    public function index()
    {
        $dataMain = DataMain::first();
        $cardBlueData = CardBlueData::all();
        $accordionData = AccordionData::all();
        $cardSubcontractData = CardSubcontractData::all();

        $cardSubcontractData = CardSubcontractData::orderBy('id')->get()->map(function($adv){
            return [
                'title' => $adv->title,
                'description' => $adv->description,
                'image' => $adv->image ? asset('storage/' . $adv->image) : null,
            ];
        })->toArray();

        $recData = RecData::all();
        $partFirstData = PartFirstData::all();
        $partSecondData = PartSecondData::all();
//dd($dataMain);
        $groupTag = [
            'dataMain' => [
                'title' => [$dataMain->title ?? 'Партнёрам'],
                'description' => $dataMain->description ?? ''
            ],
            'cardBlueData' => $cardBlueData,
            'accordionData' => $accordionData,
            'cardSubcontractData' => $cardSubcontractData,
            'recData' => $recData,
            'partFirstData' => $partFirstData,
            'partSecondData' => $partSecondData,
        ];

        return Inertia::render('partners/index', [
            'groupTag' => $groupTag
        ]);
    }
}
