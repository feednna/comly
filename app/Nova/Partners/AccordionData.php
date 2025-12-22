<?php

namespace App\Nova\Partners;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;

class AccordionData extends Resource
{
    public static $model = \App\Models\Partners\AccordionData::class;
    public static $title = 'title';
    public static $search = ['title', 'content'];
    public static $group = 'Партнёрам';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title')->sortable(),
            Text::make('Content')->hideFromIndex(),
        ];
    }
    public static function label() { return 'Вопросы'; }
    public static function singularLabel() { return 'Вопрос'; }
}
