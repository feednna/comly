<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Resource;
use Laravel\Nova\Http\Requests\NovaRequest;


class Partner extends Resource
{
    public static $model = \App\Models\Partner::class;
    public static $title = 'title';
    public static $search = ['title', 'link'];
    public static $group = 'О компании';


    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Image::make('Логотип', 'image')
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
//            Image::make('Логотип', 'image')->disk('public'),
            Text::make('Название', 'title')->sortable(),
            Text::make('Ссылка', 'link')->hideFromIndex(),
            Number::make('Сортировка', 'sort')->sortable(),
        ];
    }

    public static function label() { return 'Партнёры'; }
    public static function singularLabel() { return 'Партнёр'; }
}
