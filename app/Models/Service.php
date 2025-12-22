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
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'url', 'img', 'active', 'description'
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

    public function wwdBlocks() {
        return $this->hasMany(ServiceWwd::class);
    }
}
