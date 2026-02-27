<?php

// namespace App\Nova\Support;

// use Laravel\Nova\Fields\ID;
// use Laravel\Nova\Fields\Text;
// use Laravel\Nova\Fields\Textarea;
// use Illuminate\Http\Request;
// use Laravel\Nova\Resource;

// class SupportDataMain extends Resource
// {
//     public static $model = \App\Models\Support\SupportDataMain::class;

//     public static $title = 'id';

//     public static $search = [
//         'id', 'description', 'breadcrumbs_title', 'breadcrumbs_title_mobile'
//     ];
//     public static $group = 'Техподдержка';

//     public function fields(Request $request)
//     {
//         return [
//             ID::make()->sortable(),

//             Text::make('Title', 'title'),

//             Textarea::make('Description')->alwaysShow(),

//             Text::make('Breadcrumbs Title Mobile', 'breadcrumbs_title_mobile'),

//             Text::make('Breadcrumbs Title', 'breadcrumbs_title'),

//             Text::make('Breadcrumbs URL', 'breadcrumbs_url'),
//         ];
//     }
// }
