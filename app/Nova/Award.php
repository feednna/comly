<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Resource;
use Laravel\Nova\Http\Requests\NovaRequest;

class Award extends Resource
{
    public static $model = \App\Models\Award::class;
    public static $title = 'id';
    public static $group = 'О компании';


    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Image::make('Превью', 'preview')
                ->disk('public')
                ->preview(fn($value) => $value ? asset('storage/'.$value) : null)
                ->store(function (Request $request) {
                    if ($request->hasFile('preview')) {
                        $path = $request->file('preview')->store('awards', 'public');
                        return ['preview' => $path];
                    }
                    return [];
                }),
            Image::make('Изображение', 'image')
                ->disk('public')
                ->preview(function ($value) {
                    return $value ? asset($value) : null;
                })
                ->store(function (Request $request, $model) {
                    if ($request->hasFile('image')) {
                        $path = $request->file('image')->store('about', 'public');
                        return ['image' => $path];
                    }
                    return [];
                }),
//            Image::make('Превью', 'preview'),
//            Image::make('Изображение', 'image'),
            Number::make('Сортировка', 'sort')->sortable(),
        ];
    }

    public static function label() { return 'Награды'; }
    public static function singularLabel() { return 'Награда'; }
}
