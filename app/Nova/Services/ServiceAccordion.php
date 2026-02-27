<?php

namespace App\Nova\Services;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Illuminate\Http\Request;
use App\Nova\Resource;

class ServiceAccordion extends Resource
{
    public static $model = \App\Models\Services\ServiceAccordion::class;
    public static $title = 'title';
    public static $search = ['id', 'title'];
    public static $group = 'Услуги B2B';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Service'),
            Text::make('Title'),
            Textarea::make('Content')->alwaysShow(),
        ];
    }

    public static function label() { return 'Аккордеоны FAQ'; }
    public static function singularLabel() { return 'Аккордеон FAQ'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
