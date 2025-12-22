<?php

namespace App\Nova\Home;

use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Number;

class HomeClient extends Resource
{
    public static $model = \App\Models\Home\HomeClient::class;

    public static $title = 'title';

    public static $search = ['id', 'title'];
    public static $group = 'Главная';

    public static function label() { return 'Клиенты'; }
    public static function singularLabel() { return 'Клиент'; }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Название', 'title')
                ->nullable(),

            Image::make('SVG логотип', 'svg')
                ->disk('public')
                ->path('clients')
                ->prunable(),

            Number::make('Сортировка', 'sort')
                ->default(0)
                ->sortable(),
        ];
    }
}
