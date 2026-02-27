<?php
// namespace App\Nova\Support;

// use Laravel\Nova\Fields\ID;
// use Laravel\Nova\Fields\Text;
// use Laravel\Nova\Fields\Textarea;
// use Laravel\Nova\Resource;
// use Illuminate\Http\Request;

// class SupportAccordion extends Resource
// {
//     public static $model = \App\Models\Support\SupportAccordion::class;
//     public static $title = 'title';
//     public static $group = 'Техподдержка';

//     public function fields(Request $request)
//     {
//         return [
//             ID::make()->sortable(),

//             Text::make('Title', 'title')->sortable(),
//             Textarea::make('Content', 'content')->alwaysShow(),
//         ];
//     }
//     public static function label() { return 'Вопросы'; }
//     public static function singularLabel() { return 'Вопрос'; }
// }
