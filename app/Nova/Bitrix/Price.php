<?php

namespace App\Nova\Bitrix;

use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;

class Price extends Resource
{
    public static $model = \App\Models\Bitrix\Price::class;
    public static $title = 'title';
    public static $group = 'Услуги Bitrix24';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title', 'title')->rules('required'),
            Text::make('Time', 'time')->nullable(),
            Text::make('Value', 'value')->nullable(),
        ];
    }

    public static function label() { return 'Прайс-позиции'; }
    public static function singularLabel() { return 'Позиция прайса'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
