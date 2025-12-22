<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Resource;
use Laravel\Nova\Http\Requests\NovaRequest;

class FooterService extends Resource
{
    public static $model = \App\Models\FooterService::class;
    public static $title = 'title';
    public static $group = 'Настройки';

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Название', 'title')->rules('required', 'max:255'),
            Text::make('Ссылка', 'link')->rules('required', 'max:255'),
            Number::make('Сортировка', 'sort')->sortable()->default(0),
            Boolean::make('Отключено', 'disabled')->default(false),
        ];
    }

    public static function label() { return 'Услуги футера'; }
    public static function singularLabel() { return 'Услуга футера'; }
}
