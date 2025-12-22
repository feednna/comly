<?php

namespace App\Nova\Partners;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;

class PartSecondData extends Resource
{
    public static $model = \App\Models\Partners\PartSecondData::class;
    public static $title = 'data';
    public static $search = ['data'];
    public static $group = 'Партнёрам';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Data')->sortable(),
            Boolean::make('SVG'),
        ];
    }
    public static function label() { return 'Привлекаем партнеров'; }
    public static function singularLabel() { return 'Партнер'; }
}
