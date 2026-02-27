<?php

namespace App\Nova\Cases;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\HasMany;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;

class CaseFilter extends Resource
{
    public static $model = \App\Models\Cases\CaseFilter::class;
    public static $group = 'Кейсы';

    public static function label() { return 'Фильтры'; }
    public static function singularLabel() { return 'Фильтр'; }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title')->rules('required'),
            Text::make('Type')->help('type или branch')->rules('required'),
            Boolean::make('Active')->default(true),
            HasMany::make('Tags', 'tags', CaseFilterTag::class),
        ];
    }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
