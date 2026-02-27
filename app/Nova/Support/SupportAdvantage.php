<?php
namespace App\Nova\Support;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Resource;
use Illuminate\Http\Request;

class SupportAdvantage extends Resource
{
    public static $model = \App\Models\Support\SupportAdvantage::class;
    public static $title = 'title';
    public static $group = 'Техподдержка';

/*************  ✨ Windsurf Command ⭐  *************/
/**
 * Get the fields displayed by the resource.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return array
 */
/*******  0bdaeeef-9213-4946-88e1-a0d24a553406  *******/    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title', 'title')->sortable(),
            Image::make('Icon', 'icon')
                ->disk('public')
                ->preview(fn($value) => $value ? asset('storage/' . $value) : null)
                ->store(function (Request $request, $model) {
                    if ($request->hasFile('icon')) {
                        $path = $request->file('icon')->store('', 'public');
                        return ['icon' => $path];
                    }
                    return [];
                }),
            Textarea::make('Items', 'items')
                ->resolveUsing(fn($value) => is_array($value) ? implode("\n", $value) : $value)
                ->fillUsing(function ($request, $model, $attribute, $requestAttribute) {
                    $model->{$attribute} = explode("\n", $request->{$requestAttribute});
                }),
        ];
    }
    public static function label() { return 'Преимущества'; }
    public static function singularLabel() { return 'Преимущество'; }
    public static function availableForNavigation(Request $request)
    {
        return false;
    }
}
