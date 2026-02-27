<?php

namespace App\Nova\Services;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\BelongsTo;
use Illuminate\Http\Request;
use App\Nova\Resource;

class ServiceStandard extends Resource
{
    public static $model = \App\Models\Services\ServiceStandard::class;
    public static $title = 'title';
    public static $search = ['id', 'title', 'text'];
    public static $group = 'Услуги B2B';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Service'),
            Text::make('Title'),
            Text::make('Text'),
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

    public static function label() { return 'Стандарты'; }
    public static function singularLabel() { return 'Стандарт'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
