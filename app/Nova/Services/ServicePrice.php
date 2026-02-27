<?php

namespace App\Nova\Services;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Illuminate\Http\Request;
use App\Nova\Resource;

class ServicePrice extends Resource
{
    public static $model = \App\Models\Services\ServicePrice::class;
    public static $title = 'title';
    public static $search = ['id', 'title'];
    public static $group = 'Услуги B2B';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            // BelongsTo::make('Service'),
            Text::make('Title'),
            Textarea::make('Description'),

            Textarea::make('Content')
                ->alwaysShow()
                ->resolveUsing(function ($value) {
                    return $value ? json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '';
                })
                ->fillUsing(function ($request, $model, $attribute, $requestAttribute) {
                    $model->{$attribute} = $request[$requestAttribute] ? json_decode($request[$requestAttribute], true) : [];
                })
                ->help('Редактируйте JSON как массив объектов. Символы и кириллица будут отображаться корректно.'),
        ];
    }

    public static function label() { return 'Цены / Пакеты'; }
    public static function singularLabel() { return 'Цена / Пакет'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
