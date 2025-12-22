<?php

namespace App\Nova\Home;

use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Number;

class HomeNewsTag extends Resource
{
    public static $model = \App\Models\Home\HomeNewsTag::class;

    public static $title = 'title';

    public static $search = [
        'id', 'title'
    ];

    public static $group = 'Главная';

    public static function label() { return 'Теги новостей'; }
    public static function singularLabel() { return 'Тег'; }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            BelongsTo::make('Новость', 'news', HomeNews::class),

            Text::make('Название', 'title')->rules('required'),

            Boolean::make('Зелёный', 'green'),

            Number::make('Сортировка', 'sort')->default(0),
        ];
    }
}
