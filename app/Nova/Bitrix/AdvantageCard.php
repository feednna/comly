<?php

namespace App\Nova\Bitrix;

use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\BelongsTo;

class AdvantageCard extends Resource
{
    public static $model = \App\Models\Bitrix\AdvantageCard::class;
    public static $title = 'title';
    public static $group = 'Услуги Bitrix24';

    public function fields(Request $request)
    {
        
        return [
            ID::make()->sortable(),
            Number::make('Group ID', 'group_id')->rules('required')->sortable(),
            Number::make('Order', 'order')->sortable()->rules('nullable'),
            Text::make('Title', 'title')->rules('nullable'),
            Image::make('Image', 'image')
                ->disk('public')
                ->preview(fn($value) => $value ? asset('storage/' . $value) : null)
                ->store(function (Request $request, $model) {
                    if ($request->hasFile('image')) {
                        $path = $request->file('image')->store('', 'public');
                        return ['image' => $path];
                    }
                    return [];
                }),
            Text::make('Icon', 'icon')->nullable(),
            HasMany::make('Items', 'items', AdvantageItem::class),
        ];
    }

    public static function label() { return 'Карточки преимуществ (группы)'; }
    public static function singularLabel() { return 'Карточка преимущества'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
