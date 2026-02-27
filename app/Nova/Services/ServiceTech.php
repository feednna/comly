<?php

namespace App\Nova\Services;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Textarea;
use Illuminate\Http\Request;
use App\Nova\Resource;

class ServiceTech extends Resource
{
    public static $model = \App\Models\Services\ServiceTech::class;
    public static $title = 'title';
    public static $search = ['id', 'title'];
    public static $group = 'Услуги B2B';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Service'),
            Text::make('Title'),
            // Textarea::make('Tags')
            //     ->help('Через запятую')
            //     ->alwaysShow()
            //     ->resolveUsing(function ($value) {
            //         return is_string($value) ? explode(',', $value) : $value;
            //     })
            //     ->fillUsing(function ($request, $model, $attribute, $requestAttribute) {
            //         $input = $request->get($requestAttribute);
            //         $model->$attribute = is_array($input) ? implode(',', $input) : $input;
            //     }),
            Textarea::make('Tags')
                ->help('Через запятую')
                ->alwaysShow(),
            Textarea::make('Description')->hideFromIndex(),
        ];
    }

    public static function label() { return 'Технологии'; }
    public static function singularLabel() { return 'Технология'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
