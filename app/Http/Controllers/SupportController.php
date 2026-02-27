<?php

namespace App\Http\Controllers;

use App\Models\Cases\Cases;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Support\SupportDataMain;
use App\Models\Support\SupportAdvantage;
use App\Models\Support\SupportCover;
use App\Models\Support\SupportPrice;
use App\Models\Support\SupportAccordion;
use App\Models\Support\SupportStep;


class SupportController extends Controller
{
    public function index()
    {
        $cardData = Cases::with('tags')->orderBy('sort')->get()->map(function($case) {
            return [
                'title' => $case->title,
                'url' => route('cases.show', $case->slug),
                'img' => $case->img ? asset('storage/' . $case->img) : null,
                'tag' => $case->tags->first()?->title ?? '',
            ];
        })->toArray();
        $dataMain = SupportDataMain::orderBy('id')->first();

        $groupTag = [
            'dataMain' => $dataMain ? [
                'title' => $dataMain->title,
                'description' => $dataMain->description,
                'breadcrumbs' => [
                    'titleMobile' => $dataMain->breadcrumbs_title_mobile ?? 'Услуги',
                    'title' => $dataMain->breadcrumbs_title ?? 'Все услуги',
                    'url' => $dataMain->breadcrumbs_url ?? '/services',
                ],
            ] : null,
            'cardAdvantageData' => SupportAdvantage::orderBy('id')->get()->map(fn($adv) => [
                'title' => $adv->title,
                'icon' => $adv->icon ? asset('storage/' . $adv->icon) : null,
                'items' => $adv->items,
            ])->toArray(),
            'cardCoverData' => SupportCover::orderBy('id')->get()->map(fn($c) => [
                'title' => $c->title,
                'list' => $c->list,
            ])->toArray(),
            'cardPriceData' => SupportPrice::orderBy('id')->get()->map(fn($p) => [
                'title' => $p->title,
                'description' => $p->description,
                'time' => $p->time,
                'value' => $p->value,
            ])->toArray(),
            'accordionData' => SupportAccordion::orderBy('id')->get()->map(fn($a) => [
                'title' => $a->title,
                'content' => $a->content,
            ])->toArray(),
            'cardStepData' => SupportStep::orderBy('id')->get()->map(fn($s) => [
                'title' => $s->title,
                'list' => $s->list,
                'img' => $s->img,
            ])->toArray(),
        ];

        return Inertia::render('services/technical-support', [
            'groupTag' => $groupTag,
            'cardCaseData' => $cardData
        ]);
    }
}
