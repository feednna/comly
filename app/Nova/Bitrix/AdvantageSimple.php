<?php

namespace App\Nova\Bitrix;

use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Image;

class AdvantageSimple extends Resource
{
    public static $model = \App\Models\Bitrix\AdvantageSimple::class;
    public static $title = 'title';
    public static $group = 'Услуги Bitrix24';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title', 'title')->rules('required'),
            Image::make('Icon', 'icon')
                ->disk('public')
                ->preview(fn($value) => $value ? asset('storage/' . $value) : null)
                ->store(function (Request $request, $model) {
                    if ($request->hasFile('icon')) {
                        $path = $request->file('icon')->store('', 'public');
                        return ['icon' => $path];
                    }
                    return [];
                }),
        ];
    }

    public static function label() { return 'Преимущества (блок simple)'; }
    public static function singularLabel() { return 'Преимущество (simple)'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
