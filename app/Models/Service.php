<?php

namespace App\Models;

use App\Models\Services\ServiceAccordion;
use App\Models\Services\ServiceAccordionStep;
use App\Models\Services\ServiceAdvantage;
use App\Models\Services\ServiceCooperation;
use App\Models\Services\ServicePrice;
use App\Models\Services\ServiceStandard;
use App\Models\Services\ServiceTech;
use App\Models\Services\ServiceWwd;
use App\Models\Bitrix\Task;
use App\Models\Bitrix\AdvantageCard;
use App\Models\Bitrix\AdvantageItem;
use App\Models\Services\ServiceWwdCase;
use App\Models\Support\SupportAdvantage;
use App\Models\Support\SupportCover;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $img
 * @property int $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $sort
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ServiceAccordionStep> $accordionSteps
 * @property-read int|null $accordion_steps_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ServiceAccordion> $accordions
 * @property-read int|null $accordions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ServiceAdvantage> $advantages
 * @property-read int|null $advantages_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ServiceCooperation> $cooperations
 * @property-read int|null $cooperations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ServicePrice> $prices
 * @property-read int|null $prices_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ServiceStandard> $standards
 * @property-read int|null $standards_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ServiceTech> $techs
 * @property-read int|null $techs_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ServiceWwd> $wwdBlocks
 * @property-read int|null $wwd_blocks_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'img', 'active', 'description'
    ];

    public function advantages() {
        return $this->hasMany(ServiceAdvantage::class);
    }

    public function techs() {
        return $this->hasMany(ServiceTech::class);
    }

    public function accordionSteps() {
        return $this->hasMany(ServiceAccordionStep::class);
    }

    public function accordions() {
        return $this->hasMany(ServiceAccordion::class);
    }

    public function standards() {
        return $this->hasMany(ServiceStandard::class);
    }

    public function prices() {
        return $this->hasMany(ServicePrice::class);
    }

    public function cooperations() {
        return $this->hasMany(ServiceCooperation::class);
    }

    public function cases()
    {
        return $this->belongsToMany(
            \App\Models\Cases\Cases::class,
            'case_service',
            'service_id',
            'cases_id'
        );
    }
    public function wwdBlocks() {
        return $this->hasMany(ServiceWwd::class);
    }
    public function serviceWwdCase() {
        return $this->hasMany(ServiceWwdCase::class);
    }
    public function tasks()
    {
        return $this->hasMany(Task::class, 'service_id');
    }
    public function advantageCard()
    {
        return $this->hasMany(AdvantageCard::class, 'service_id');
    }
    public function advantageItem()
    {
        return $this->hasMany(AdvantageItem::class, 'service_id');
    }
    public function supportAdvantage()
    {
        return $this->hasMany(SupportAdvantage::class, 'service_id');
    }
    public function supportCover()
    {
        return $this->hasMany(SupportCover::class, 'service_id');
    }
}
