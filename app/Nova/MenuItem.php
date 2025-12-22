<?php
namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Resource;
use Laravel\Nova\Http\Requests\NovaRequest;

class MenuItem extends Resource
{
public static $model = \App\Models\MenuItem::class;

public static $title = 'title';

public static $group = 'Настройки';

public function fields(NovaRequest $request)
{
    return [
        ID::make()->sortable(),

        Text::make('Название', 'title')
        ->rules('required', 'max:255'),

        Text::make('Ссылка', 'link')
        ->rules('required', 'max:255'),

        Number::make('Сортировка', 'sort')
        ->sortable()
        ->default(0),
    ];
}

public static function label() { return 'Меню'; }
public static function singularLabel() { return 'Пункт меню'; }
}
