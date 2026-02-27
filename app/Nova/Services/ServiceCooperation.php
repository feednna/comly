<?php

namespace App\Nova\Services;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Textarea;
use Illuminate\Http\Request;
use App\Nova\Resource;

class ServiceCooperation extends Resource
{
    public static $model = \App\Models\Services\ServiceCooperation::class;
    public static $title = 'title';
    public static $search = ['id', 'title'];
    public static $group = 'Услуги B2B';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Service'),
            Text::make('Title'),
            Image::make('Image', 'img')
                ->disk('public')
                ->preview(fn($value) => $value ? asset('storage/' . $value) : null)
                ->store(function (Request $request, $model) {
                    if ($request->hasFile('img')) {
                        $path = $request->file('img')->store('', 'public');
                        return ['img' => $path];
                    }
                    return [];
                }),

//            Image::make('Image', 'img')->disk('public'),
            Textarea::make('Content')
                ->alwaysShow()
                ->resolveUsing(function ($value) {
                    return is_array($value) ? json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : $value;
                })
                ->fillUsing(function ($request, $model, $attribute, $requestAttribute) {
                    $input = $request->get($requestAttribute);
                    $model->$attribute = is_string($input) ? $input : json_encode($input, JSON_UNESCAPED_UNICODE);
                }),


        ];
    }

    public static function label() { return 'Модели сотрудничества'; }
    public static function singularLabel() { return 'Модель сотрудничества'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
