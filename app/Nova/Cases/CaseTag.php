<?php

namespace App\Nova\Cases;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\BelongsTo;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;

class CaseTag extends Resource
{
    public static $model = \App\Models\Cases\CaseTag::class;
    public static $group = 'Кейсы';

    public static function label() { return 'Теги кейса'; }
    public static function singularLabel() { return 'Тег кейса'; }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Case', 'case', Cases::class),
            Text::make('Title')->rules('required'),
            Text::make('Url')->rules('required'),
            Boolean::make('Active')->default(true),
        ];
    }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
