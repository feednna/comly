<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Resource;
use Laravel\Nova\Http\Requests\NovaRequest;

class TeamMember extends Resource
{
    public static $model = \App\Models\TeamMember::class;
    public static $title = 'name';
    public static $search = ['name', 'position'];
    public static $group = 'О компании';


    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Image::make('Фото', 'image')->disk('public')->path('team'),
            Text::make('Имя', 'name')->sortable(),
            Text::make('Должность', 'position')->sortable(),
            Number::make('Сортировка', 'sort')->sortable(),
        ];
    }

    public static function label() { return 'Команда'; }
    public static function singularLabel() { return 'Сотрудник'; }
}
