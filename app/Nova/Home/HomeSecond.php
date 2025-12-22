<?php

namespace App\Nova\Home;

use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Image;

class HomeSecond extends Resource
{
    public static $model = \App\Models\Home\HomeSecond::class;

    public static $title = 'id';

    public static $search = ['id'];

    public static $group = 'Главная';

    public static function label() { return 'Заголовок'; }
    public static function singularLabel() { return 'Заголовок'; }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            Textarea::make('Строки (десктоп)', 'lines')
                ->help('Укажите значения через перенос строки')
                ->resolveUsing(fn($v) => is_array($v) ? implode("\n", $v) : $v)
                ->fillUsing(function ($request, $model, $attribute, $requestAttribute) {
                    $model->lines = array_filter(array_map('trim', explode("\n", $request->$requestAttribute)));
                }),

            Textarea::make('Строки (мобилка)', 'lines_mob')
                ->help('Укажите значения через перенос строки')
                ->resolveUsing(fn($v) => is_array($v) ? implode("\n", $v) : $v)
                ->fillUsing(function ($request, $model, $attribute, $requestAttribute) {
                    $model->lines_mob = array_filter(array_map('trim', explode("\n", $request->$requestAttribute)));
                }),

            Image::make('Digit PNG', 'digit_png')
                ->disk('public')
                ->path('home')
                ->prunable(),

            Image::make('Digit SVG', 'digit_svg')
                ->disk('public')
                ->path('home')
                ->prunable(),
        ];
    }
}
