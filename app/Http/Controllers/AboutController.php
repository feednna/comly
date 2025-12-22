<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

use App\Models\{AboutPage, Advantage, TeamMember, Partner, Award, Recommend};
use App\Http\Resources\{
    AdvantageResource,
    TeamMemberResource,
    PartnerResource,
    AwardResource,
    RecommendResource
};

class AboutController extends Controller
{
    public function index()
    {
        $about = AboutPage::first();
        $advantage = Advantage::orderBy('sort')->get()->map(function($adv) {
            return [
                'title' => $adv->title,
                'items' => $adv->items,
                'icon' => $adv->icon ? asset('storage/' . $adv->icon) : null,
                'image' => $adv->image ? asset('storage/' . $adv->image) : null,
                'sort' => $adv->sort,
            ];
        });
        $team = TeamMember::orderBy('sort')->get()->map(function($team) {
            return [
                'name' => $team->name,
                'position' => $team->position,
//                'icon' => $adv->icon ? asset('storage/' . $adv->icon) : null,
                'image' => $team->image ? asset('storage/' . $team->image) : null,
                'sort' => $team->sort,
            ];
        });
//        $team = TeamMember::all();
//        $partners = Partner::all();
        $partners = Partner::orderBy('sort')->get()->map(function($pr) {
            return [
                'title' => $pr->title,
                'image' => $pr->image ? asset('storage/' . $pr->image) : null,

//                'image' => $pr->image,
                'link' => $pr->link,
                'sort' => $pr->sort,
            ];
        });
        $awards = Award::orderBy('sort')->get()->map(function($aw) {
            return [
                'preview' => $aw->preview ? asset('storage/' . $aw->preview) : null,

//                'preview' => $aw->preview,
                'image' => $aw->image ? asset('storage/' . $aw->image) : null,
                'sort' => $aw->sort,
            ];
        });
//        $awards = Award::all();
        $recommends = Recommend::all();
        //dd($about);

        $groupTag = [
            'dataMain' => [
                'title' => [$about->title ?? 'О компании'],
                'text' => $about->text ?? ''
            ],
            'advantage' => $advantage,
            'team' => $team,
            'partners' => $partners,
            'awards' => $awards,
            'recommends' => $recommends,
            'awardsTitle' => 'Награды'
        ];
        //$advantages = RecommendResource::collection(Recommend::orderBy('sort')->get());

        //dd($advantages->toArray(request()));

        return Inertia::render('about/index', ['groupTag' => $groupTag]);
    }
}

