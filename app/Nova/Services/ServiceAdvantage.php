<?php

namespace App\Nova\Services;

use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\BelongsTo;

class ServiceAdvantage extends Resource
{
    public static $model = \App\Models\Services\ServiceAdvantage::class;
    public static $title = 'title';
    public static $search = ['id', 'title'];
    public static $group = 'Услуги B2B';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            // BelongsTo::make('Service'),
            Text::make('Title'),
            Image::make('Icon', 'icon')
                ->disk('public') // обязательно public
                ->preview(fn($value) => $value ? asset('storage/' . $value) : null)
                ->store(function (Request $request, $model) {
                    if ($request->hasFile('icon')) {
                        $path = $request->file('icon')->store('', 'public'); // сохраняем прямо в storage/app/public
                        return ['icon' => $path];
                    }
                    return [];
                }),


//            Text::make('Icon'),
            Text::make('Description')->hideFromIndex(),
        ];
    }

    public static function label() { return 'Преимущества'; }
    public static function singularLabel() { return 'Преимущество'; }

    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
