<?php

namespace App\Nova\Partners;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;

class RecData extends Resource
{
    public static $model = \App\Models\Partners\RecData::class;
    public static $title = 'author_name';
    public static $search = ['text', 'author_name', 'author_job'];
    public static $group = 'Партнёрам';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Text')->hideFromIndex(),
            Text::make('Author Name')->sortable(),
            Text::make('Author Job')->hideFromIndex(),
            Text::make('Link')->hideFromIndex(),
        ];
    }
    public static function label() { return 'Рекомендации'; }
    public static function singularLabel() { return 'Рекомендация'; }
}
