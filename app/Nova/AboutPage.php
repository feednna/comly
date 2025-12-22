<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Resource;
use Laravel\Nova\Http\Requests\NovaRequest;

class AboutPage extends Resource
{
    public static $model = \App\Models\AboutPage::class;
    public static $title = 'title';
    public static $search = ['title'];
    public static $group = 'О компании';

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Заголовок', 'title')->sortable()->rules('required', 'max:255'),
            Trix::make('Текст', 'text')->alwaysShow(),
        ];
    }

    public static function label()
    {
        return 'О компании';
    }

    public static function singularLabel()
    {
        return 'Блок «О компании»';
    }
}
