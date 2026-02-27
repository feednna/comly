<?php

namespace App\Nova\Bitrix;

use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\BelongsTo;

class AdvantageItem extends Resource
{
    public static $model = \App\Models\Bitrix\AdvantageItem::class;
    public static $title = 'value';
    public static $group = 'Услуги Bitrix24';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Card', 'card', AdvantageCard::class),
            Text::make('Value', 'value')->rules('required'),
        ];
    }

    public static function label() { return 'Пункты карточки (items)'; }
    public static function singularLabel() { return 'Пункт карточки'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
