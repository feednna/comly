<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Resource;
use Laravel\Nova\Http\Requests\NovaRequest;

class FooterContact extends Resource
{
    public static $model = \App\Models\FooterContact::class;
    public static $title = 'email';
    public static $group = 'Настройки';

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Email', 'email')
                ->rules('required', 'email', 'max:255'),

            Text::make('Телефон', 'phone')
                ->rules('required', 'max:255'),

            Number::make('Сортировка', 'sort')->sortable()->default(0),
        ];
    }

    public static function label() { return 'Контакты футера'; }
    public static function singularLabel() { return 'Контакт футера'; }
}
