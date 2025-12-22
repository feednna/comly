<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Cases\Cases;
use App\Models\Cases\CaseDetailBlock;
use App\Models\Cases\CaseFilter;
use App\Models\Cases\CaseRecommend;

class CasesController extends Controller
{
    public function index()
    {
        // Получаем все кейсы
        $cases = Cases::with(['tags'])->orderBy('sort')->get();

        // Группировка тегов по типам и отраслям
        $groupTag = CaseFilter::with('tags')->get()->map(function($filter) {
            return [
                'title' => $filter->title,
                'type' => $filter->type,
                'tags' => $filter->tags->map(function($tag) {
                    return [
                        'name' => $tag->name,
                        'link' => $tag->link,
                        'active' => false
                    ];
                })->toArray()
            ];
        })->toArray();

        $dataMain = ['title' => ['Кейсы']];

        $cardData = $cases->map(function($case) {
            return [
                'title' => $case->title,
                'url' => route('cases.show', $case->slug),
                'slug' => $case->slug,
                'img' => $case->img ? asset('storage/' . $case->img) : null,

//                'img' => $case->img,
                'tags' => $case->tags->map(function($tag) {
                    return [
                        'title' => $tag->title,
                        'url' => $tag->url
                    ];
                })->toArray()
            ];
        })->toArray();

        return Inertia::render('cases/index', [
            'groupTag' => $groupTag,
            'dataMain' => $dataMain,
            'cardData' => $cardData
        ]);
    }

    public function show($slug)
    {
        $case = Cases::with(['detailBlocks', 'recommends'])->where('slug', $slug)->firstOrFail();

        $data = [
            'breadcrumbs' => [
                'titleMobile' => 'Кейсы',
                'title' => 'Все кейсы',
                'url' => route('cases.index')
            ],
            'title' => [$case->title],
            'client' => $case->client ?? '',
            'image' => asset($case->img),
            'data' => $case->detailBlocks->map(function($block) {
                $arr = [
                    'title' => $block->title,
                    'text' => $block->text
                ];
                if($block->bigImage) {
                    $arr['bigImage'] = [
                        'url' => asset($block->bigImage),
                        'caption' => $block->caption ?? null
                    ];
                }
                if($block->smallImages) {
                    $arr['smallImages'] = collect($block->smallImages)->map(fn($img) => ['url' => asset($img)])->toArray();
                }
                if($block->video) {
                    $arr['video'] = asset($block->video);
                    $arr['poster'] = asset($block->poster);
                }
                if($block->quote) {
                    $arr['quote'] = $block->quote;
                }
                if($block->hr) {
                    $arr['hr'] = true;
                }
                return $arr;
            })->toArray(),
            'recommends' => $case->recommends->map(function($rec) {
                return [
                    'text' => $rec->text,
                    'video' => $rec->video ? asset('video/' . $rec->video) : null,
                    'poster' => $rec->poster ? asset('images/cases/' . $rec->poster) : null,
                    'author' => $rec->author,
                    'link' => $rec->link ?? null
                ];
            })->toArray(),
            'groupTag' => $case->tags->map(function($tag) {
                return ['name' => $tag->title, 'link' => $tag->url];
            })->toArray()
        ];

        return Inertia::render('cases/case-detail', [
            'data' => $data
        ]);
    }
}
