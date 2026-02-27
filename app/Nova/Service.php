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
use App\Models\Bitrix\Task;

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
            HasMany::make('Преимущества (мелкий блок)', 'advantages', \App\Nova\Services\ServiceAdvantage::class),

            HasMany::make('Технологический стек', 'techs', \App\Nova\Services\ServiceTech::class),
            // ->canSee(function ($request)
            //  {return $this->techs()->exists();})
            

            HasMany::make('Аккордеон', 'accordions', \App\Nova\Services\ServiceAccordion::class),
            // ->canSee(function ($request) {return $this->accordions()->exists();})
            
            HasMany::make('Accordion Steps', 'accordionSteps', \App\Nova\Services\ServiceAccordionStep::class)->canSee(function ($request) {
                return $this->accordions()->exists();
            }),
            HasMany::make('Стандарты', 'standards', \App\Nova\Services\ServiceStandard::class),
            // ->canSee(function ($request) {return $this->standards()->exists();}),

            HasMany::make('Цены', 'prices', \App\Nova\Services\ServicePrice::class),
            // ->canSee(function ($request) {return $this->prices()->exists();}),

            // HasMany::make('Prices', 'prices', \App\Nova\Services\ServicePrice::class),
            // ->canSee(function ($request) {return $this->prices()->exists();}),

            HasMany::make('Варианты сотрудничества', 'cooperations', \App\Nova\Services\ServiceCooperation::class),
            // ->canSee(function ($request) {return $this->cooperations()->exists(); }),

            HasMany::make('Что мы можем', 'wwdBlocks', \App\Nova\Services\ServiceWwd::class),

            HasMany::make('Кейсы (слайдер)', 'serviceWwdCase', \App\Nova\Services\ServiceWwdCase::class),

            HasMany::make('Задачи (карточки)', 'tasks', \App\Nova\Bitrix\Task::class),

            HasMany::make('Подход к работам ', 'advantageCard', \App\Nova\Bitrix\AdvantageCard::class),

            // HasMany::make('AdvantageItem', 'advantageItem', \App\Nova\Bitrix\AdvantageItem::class)  
            //  ->canSee(function ($request) {return $this->advantageCard()->exists();}),

            HasMany::make('Преимущества (большой блок с лого)', 'supportAdvantage', \App\Nova\Support\SupportAdvantage::class),
                        
            HasMany::make('Задачи (список с анимацией)', 'supportCover', \App\Nova\Support\SupportCover::class),
        ];
    }
    public static function label() { return 'Услуги'; }
    public static function singularLabel() { return 'Услуга'; }
}
