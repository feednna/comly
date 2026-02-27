<?php

namespace App\Nova\Bitrix;

use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;

class DataMain extends Resource
{
    public static $model = \App\Models\Bitrix\DataMain::class;
    public static $title = 'title';
    public static $group = 'Услуги Bitrix24';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title', 'title')->rules('required'),
            Textarea::make('Description', 'description')->rules('nullable'),
            Text::make('Breadcrumbs Title', 'breadcrumbs_title')->nullable(),
            Text::make('Breadcrumbs Title Mobile', 'breadcrumbs_title_mobile')->nullable(),
            Text::make('Breadcrumbs URL', 'breadcrumbs_url')->nullable(),
        ];
    }

    public static function label() { return 'Главный блок'; }
    public static function singularLabel() { return 'Главный блок'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
