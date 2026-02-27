<?php

namespace App\Nova\Bitrix;

use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;

class Task extends Resource
{
    public static $model = \App\Models\Bitrix\Task::class;
    public static $title = 'title';
    public static $group = 'Услуги Bitrix24';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title', 'title')->rules('required'),
            Textarea::make('Description', 'description')->nullable(),
        ];
    }

    public static function label() { return 'Задачи / что делаем'; }
    public static function singularLabel() { return 'Задача'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
