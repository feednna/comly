<?php

namespace App\Nova\Cases;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Textarea;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;
//use App\Models\Cases;

class CaseRecommend extends Resource
{
    public static $model = \App\Models\Cases\CaseRecommend::class;
    public static $group = 'Кейсы';

    public static function label() { return 'Рекомендации кейса'; }
    public static function singularLabel() { return 'Рекомендация кейса'; }

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Case', 'case', Cases::class),
            Textarea::make('Text')->nullable(),
            Text::make('Video')->nullable()->help('Имя файла видео'),
            Text::make('Poster')->nullable()->help('Имя файла постера'),
            Text::make('Author')->nullable()->help('JSON с author.name, author.job, author.image'),
            Text::make('Link')->nullable()->help('Ссылка, если есть'),
            Boolean::make('Active')->default(true),
            Text::make('Sort')->default(0),
        ];
    }
}
