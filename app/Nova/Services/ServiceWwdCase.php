<?php

namespace App\Nova\Services;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Image;
use Illuminate\Http\Request;
use App\Nova\Resource;

class ServiceWwdCase extends Resource
{
    public static $model = \App\Models\Services\ServiceWwdCase::class;
    public static $title = 'title';
    public static $search = ['id', 'title'];
    public static $group = 'Услуги B2B';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('WWD', 'wwd', ServiceWwd::class),
            Text::make('Title'),
            Text::make('URL'),
            Image::make('Image', 'img')->disk('public'),
        ];
    }

    public static function label() { return 'Кейс WWD'; }
    public static function singularLabel() { return 'Кейс WWD'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
