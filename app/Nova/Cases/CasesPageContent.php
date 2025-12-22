<?php
//
//namespace App\Nova\Cases;
//
//use Laravel\Nova\Fields\ID;
//use Laravel\Nova\Fields\Image;
//use Laravel\Nova\Fields\Text;
//use Laravel\Nova\Fields\Boolean;
//use Illuminate\Http\Request;
//use Laravel\Nova\Resource;
//
//class CasesPageContent extends Resource
//{
//    public static $model = \App\Models\Cases\CasesPageContent::class;
//    public static $group = 'Кейсы';
//
//    public static function label() { return 'Страница кейсов'; }
//    public static function singularLabel() { return 'Страница кейсов'; }
//
//    public function fields(Request $request)
//    {
//        return [
//            ID::make()->sortable(),
//            Text::make('Title')->rules('required'),
//            Text::make('Description')->hideFromIndex(),
//            Image::make('Banner', 'image')
//                ->disk('public')
//                ->preview(fn($value) => $value ? asset('storage/' . $value) : null)
//                ->store(function (Request $request, $model) {
//                    if ($request->hasFile('image')) {
//                        $path = $request->file('image')->store('', 'public');
//                        return ['image' => $path];
//                    }
//                    return [];
//                }),
////            Text::make('Banner')->help('Имя файла картинки'),
//            Boolean::make('Active')->default(true),
//        ];
//    }
//}
