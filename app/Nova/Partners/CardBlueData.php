<?php

namespace App\Nova\Partners;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;

class CardBlueData extends Resource
{
    public static $model = \App\Models\Partners\CardBlueData::class;
    public static $title = 'title';
    public static $search = ['title'];
    public static $group = 'Партнёрам';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title')->sortable(),
        ];
    }
    public static function label() { return 'Карточки'; }
    public static function singularLabel() { return 'Карточка'; }
}
