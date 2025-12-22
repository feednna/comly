<?php

namespace App\Nova\Partners;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;

class DataMain extends Resource
{
    public static $model = \App\Models\Partners\DataMain::class;
    public static $title = 'title';
    public static $search = ['title', 'description'];
    public static $group = 'Партнёрам';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title', 'title')->sortable(),
            Text::make('Description', 'description')->hideFromIndex(),

        ];
    }
    public static function label() { return 'Заголовок'; }
    public static function singularLabel() { return 'Заголовок'; }
}
