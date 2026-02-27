<?php
namespace App\Nova\Support;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Resource;
use Illuminate\Http\Request;

class SupportCover extends Resource
{
    public static $model = \App\Models\Support\SupportCover::class;
    public static $title = 'title';
    public static $group = 'Техподдержка';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Title', 'title')->sortable(),

            Textarea::make('List', 'list')
            ->resolveUsing(fn($value) => is_array($value) ? implode("\n", $value) : $value)
            ->fillUsing(function ($request, $model, $attribute, $requestAttribute) {
            $model->{$attribute} = explode("\n", $request->{$requestAttribute});
            }),
        ];
    }
    public static function label() { return 'Задачи'; }
    public static function singularLabel() { return 'Задача'; }

    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
