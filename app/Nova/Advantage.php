<?php
namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Textarea;
use Illuminate\Http\Request;

class Advantage extends Resource
{
    public static $model = \App\Models\Advantage::class;
    public static $title = 'title';
    public static $search = ['id','title'];
    public static $group = 'О компании';


    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title'),

            Textarea::make('Items')->help('Каждый пункт с новой строки')->resolveUsing(fn($value)=>
            is_array($value) ? implode("\n", $value) : $value
            )->fillUsing(function($request, $model, $attribute, $requestAttribute){
                $val = $request->get($requestAttribute);
                $model->items = array_filter(array_map('trim', explode("\n", $val)));
            }),
            Image::make('Icon', 'icon')
                ->disk('public')
                ->preview(function ($value) {
                    return $value ? asset($value) : null;
                })
                ->store(function (Request $request, $model) {
                    if ($request->hasFile('icon')) {
                        $path = $request->file('icon')->store('about', 'public');
                        return ['icon' => $path];
                    }
                    return [];
                }),
            Image::make('Image', 'image')
                ->disk('public')
                ->preview(function ($value) {
                    return $value ? asset($value) : null;
                })
                ->store(function (Request $request, $model) {
                    if ($request->hasFile('image')) {
                        $path = $request->file('image')->store('about', 'public');
                        return ['image' => $path];
                    }
                    return [];
                }),
            Number::make('Sort'),
        ];
    }
    public static function label() { return 'Преимущества'; }
    public static function singularLabel() { return 'Преимущество'; }
}
