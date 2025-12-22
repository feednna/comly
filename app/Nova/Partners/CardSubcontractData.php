<?php

namespace App\Nova\Partners;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Text;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;

class CardSubcontractData extends Resource
{
    public static $model = \App\Models\Partners\CardSubcontractData::class;
    public static $title = 'title';
    public static $search = ['title', 'description'];
    public static $group = 'Партнёрам';

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title')->sortable(),
            Text::make('Description')->hideFromIndex(),
            Image::make('Image', 'image')
                ->disk('public')
                ->preview(fn($value) => $value ? asset('storage/' . $value) : null)
                ->store(function (Request $request, $model) {
                    if ($request->hasFile('image')) {
                        $path = $request->file('image')->store('', 'public');
                        return ['image' => $path];
                    }
                    return [];
                }),
//            Text::make('Image')->hideFromIndex(),
        ];
    }
    public static function label() { return 'Задачи на субподряд'; }
    public static function singularLabel() { return 'Задача'; }
}
