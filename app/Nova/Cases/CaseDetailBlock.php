<?php

namespace App\Nova\Cases;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Textarea;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;
use Laravel\Nova\Fields\Trix;

//use App\Models\Cases;


class CaseDetailBlock extends Resource
{
    public static $model = \App\Models\Cases\CaseDetailBlock::class;
    public static $group = 'Кейсы';

    public static function label() { return 'Блоки кейса'; }
    public static function singularLabel() { return 'Блок кейса'; }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Case', 'case', Cases::class),
            Text::make('Type')->rules('required')->help('title, text, image, video...'),
            Text::make('Title')->nullable(),
            Trix::make('Text')
                ->nullable()
                ->alwaysShow()
                ->help('HTML / форматируемый текст'),
            Textarea::make('Text')->nullable(),
            Text::make('Extra')->nullable()->help('JSON для изображений, видео и других данных'),
            Boolean::make('Active')->default(true),
            Text::make('Sort')->default(0),
        ];
    }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
