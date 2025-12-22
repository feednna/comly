<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Select;
use Illuminate\Http\Request;
use Laravel\Nova\Resource;

class FormField extends Resource
{
    public static $model = \App\Models\FormField::class;

    public static $title = 'label';

    public static $search = ['label', 'name'];

    public static $group = 'Формы';


    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Label')
                ->rules('required'),

            Text::make('Name')
                ->help('Системное имя: name, phone, email, task')
                ->rules('required'),

            Select::make('Type')
                ->options([
                    'text' => 'Text',
                    'email' => 'Email',
                    'tel' => 'Phone',
                    'textarea' => 'Textarea',
                ])
                ->displayUsingLabels()
                ->rules('required'),

            Boolean::make('Active')
        ];
    }

    public static function label() { return 'Поля формы'; }
    public static function singularLabel() { return 'Поле формы'; }
}
