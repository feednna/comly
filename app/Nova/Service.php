<?php

namespace App\Nova;

use App\Models\Services\ServiceAccordion;
use App\Models\Services\ServiceAccordionStep;
use App\Models\Services\ServiceAdvantage;
use App\Models\Services\ServiceCooperation;
use App\Models\Services\ServicePrice;
use App\Models\Services\ServiceStandard;
use App\Models\Services\ServiceTech;
use App\Models\Services\ServiceWwd;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Slug;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\HasMany;



class Service extends Resource
{
    /**
     * The model the resource corresponds to.
     */
    public static $model = \App\Models\Service::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     */
    public static $title = 'title';

    /**
     * The columns that should be searchable.
     */
    public static $search = [
        'id', 'title', 'url'
    ];
    public static $group = 'Услуги';

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Title'),
            Slug::make('Slug')->from('title'),
//            Text::make('Description')->hideFromIndex(),
            Boolean::make('Active'),

            Image::make('Icon', 'img')
                ->disk('public')
                ->path('images/icons')
                ->preview(function ($value) {
                    return $value ? asset($value) : null;
                })
                ->store(function (Request $request, $model) {
                    if ($request->hasFile('img')) {
                        $path = $request->file('img')->store('images/icons', 'public');
                        return ['img' => $path];
                    }
                    return [];
                }),
//            HasMany::make('Advantages', 'advantages', ServiceAdvantage::class),
//            HasMany::make('Techs', 'techs', ServiceTech::class),
//            HasMany::make('Accordion Steps', 'accordionSteps', ServiceAccordionStep::class),
//            HasMany::make('Accordions', 'accordions', ServiceAccordion::class),
//            HasMany::make('Standards', 'standards', ServiceStandard::class),
//            HasMany::make('Prices', 'prices', ServicePrice::class),
//            HasMany::make('Cooperations', 'cooperations', ServiceCooperation::class),
//            HasMany::make('WWDBlocks', 'wwdBlocks', ServiceWwd::class),
        ];
    }
    public static function label() { return 'Услуги'; }
    public static function singularLabel() { return 'Услуга'; }
}
