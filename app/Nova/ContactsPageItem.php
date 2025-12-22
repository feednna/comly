<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\URL;
use Laravel\Nova\Resource;
use Illuminate\Http\Request;

class ContactsPageItem extends Resource
{
    public static $model = \App\Models\ContactsPageItem::class;
    public static $group = 'Контакты';

    public static function label() { return 'Контакты'; }
    public static $title = 'company_name';

    public static $search = ['email', 'phone', 'company_name', 'inn'];

    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Email')->rules('nullable', 'email'),
            Text::make('Phone')->nullable(),
            Text::make('Address')->nullable(),
            URL::make('WhatsApp')->nullable(),
            URL::make('Telegram')->nullable(),

            Text::make('Company Name')->nullable(),
            Text::make('INN')->nullable(),
            Text::make('Account')->nullable(),
        ];
    }
}
