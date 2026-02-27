<?php
// namespace App\Nova\Support;

// use Laravel\Nova\Fields\ID;
// use Laravel\Nova\Fields\Text;
// use Laravel\Nova\Fields\Textarea;
// use Laravel\Nova\Resource;
// use Illuminate\Http\Request;

// class SupportPrice extends Resource
// {
//     public static $model = \App\Models\Support\SupportPrice::class;
//     public static $title = 'title';
//     public static $group = 'Техподдержка';

//     public function fields(Request $request)
//     {
//         return [
//             ID::make()->sortable(),

//             Text::make('Title', 'title')->sortable(),
//             Textarea::make('Description', 'description')->alwaysShow(),
//             Text::make('Time', 'time'),
//             Text::make('Value', 'value'),
//         ];
//     }
//     public static function label() { return 'Цены'; }
//     public static function singularLabel() { return 'Цена'; }
// }
