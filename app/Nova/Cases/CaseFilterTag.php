<?php

namespace App\Nova\Cases;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\BelongsTo;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;

class CaseFilterTag extends Resource
{
    public static $model = \App\Models\Cases\CaseFilterTag::class;
    public static $group = 'Кейсы';

    public static function label() { return 'Теги фильтра'; }
    public static function singularLabel() { return 'Тег фильтра'; }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Filter', 'filter', CaseFilter::class),
            Text::make('Name')->rules('required'),
            Text::make('Link')->rules('required'),
            Boolean::make('Active')->default(true),
        ];
    }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
