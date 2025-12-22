<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Resource;
use Laravel\Nova\Http\Requests\NovaRequest;

class Recommend extends Resource
{
    public static $model = \App\Models\Recommend::class;
    public static $title = 'author_name';
    public static $search = ['author_name', 'author_job'];
    public static $group = 'О компании';


    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Trix::make('Текст отзыва', 'text')->alwaysShow(),
            Text::make('Имя автора', 'author_name')->sortable(),
            Text::make('Компания / должность', 'author_job')->sortable(),
            Text::make('Ссылка на PDF', 'link')->hideFromIndex(),
            Number::make('Сортировка', 'sort')->sortable(),
        ];
    }

    public static function label() { return 'Отзывы'; }
    public static function singularLabel() { return 'Отзыв'; }
}
