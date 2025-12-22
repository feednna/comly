<?php

namespace App\Nova\Cases;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\HasMany;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;
use Laravel\Nova\Fields\Image;

class Cases extends Resource
{
    public static $model = \App\Models\Cases\Cases::class;
    public static $group = 'Кейсы';

    public static function label() { return 'Кейсы'; }
    public static function singularLabel() { return 'Кейс'; }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title')->rules('required'),
            Text::make('Name')->rules('required'),
            Text::make('Slug')->rules('required', 'unique:cases,slug,{{resourceId}}'),
            Image::make('Image', 'img')
                ->disk('public')
                ->creationRules('nullable', 'image')
                ->updateRules('nullable', 'image')
                ->help('Загружайте картинку кейса'),
            Boolean::make('Active')->default(true),
            HasMany::make('Tags', 'tags', CaseTag::class),
            HasMany::make('Detail Blocks', 'detailBlocks', CaseDetailBlock::class),
            HasMany::make('Recommends', 'recommends', CaseRecommend::class),
        ];
    }
}
