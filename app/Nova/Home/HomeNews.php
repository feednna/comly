<?php

namespace App\Nova\Home;

use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\Number;

class HomeNews extends Resource
{
    public static $model = \App\Models\Home\HomeNews::class;

    public static $title = 'title';

    public static $search = [
        'id', 'title'
    ];

    public static $group = 'Главная';

    public static function label() { return 'Новости'; }
    public static function singularLabel() { return 'Новость'; }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Заголовок', 'title')->rules('required'),

            Text::make('Дата', 'date'),

            Image::make('Картинка', 'img')
                ->disk('public')
                ->path('news')
                ->prunable(),

            Text::make('URL', 'url'),

            Number::make('Сортировка', 'sort')->default(0),

            HasMany::make('Теги', 'tags', HomeNewsTag::class),
        ];
    }
}
