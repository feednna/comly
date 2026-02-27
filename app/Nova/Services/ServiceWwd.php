<?php

namespace App\Nova\Services;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Illuminate\Http\Request;
use App\Nova\Resource;

class ServiceWwd extends Resource
{
    public static $model = \App\Models\Services\ServiceWwd::class;
    public static $title = 'title';
    public static $search = ['id', 'title'];
    public static $group = 'Услуги B2B';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Service'),
            Text::make('Title'),
            Textarea::make('List')->alwaysShow(),
        ];
    }

    public static function label() { return 'Блок WWD'; }
    public static function singularLabel() { return 'Блок WWD'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
