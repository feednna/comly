<?php
// namespace App\Nova\Support;

// use Laravel\Nova\Fields\ID;
// use Laravel\Nova\Fields\Text;
// use Laravel\Nova\Fields\Textarea;
// use Laravel\Nova\Fields\Image;
// use Laravel\Nova\Resource;
// use Illuminate\Http\Request;

// class SupportStep extends Resource
// {
//     public static $model = \App\Models\Support\SupportStep::class;
//     public static $title = 'title';
//     public static $group = 'Техподдержка';

//     public function fields(Request $request)
//     {
//         return [
//             ID::make()->sortable(),

//             Text::make('Title', 'title')->sortable(),

//             Textarea::make('List', 'list')
//                 ->resolveUsing(fn($value) => is_array($value) ? implode("\n", $value) : $value)
//                 ->fillUsing(function ($request, $model, $attribute, $requestAttribute) {
//                     $model->{$attribute} = explode("\n", $request->{$requestAttribute});
//                 }),

//             Image::make('Image', 'img')
//                 ->disk('public')
//                 ->preview(fn($value) => $value ? asset('storage/' . $value) : null)
//                 ->store(function (Request $request, $model) {
//                     if ($request->hasFile('img')) {
//                         $path = $request->file('img')->store('', 'public');
//                         return ['img' => $path];
//                     }
//                     return [];
//                 }),
//         ];
//     }
//     public static function label() { return 'Шаги'; }
//     public static function singularLabel() { return 'Шаг'; }
// }
