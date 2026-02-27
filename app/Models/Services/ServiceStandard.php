<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

/**
 * @property int $id
 * @property int $service_id
 * @property string|null $title
 * @property string|null $text
 * @property string|null $icon
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Service $service
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceStandard newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceStandard newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceStandard query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceStandard whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceStandard whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceStandard whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceStandard whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceStandard whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceStandard whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceStandard whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ServiceStandard extends Model
{
    use HasFactory;

    protected $fillable = ['service_id', 'title', 'text', 'icon'];

    public function service() {
        return $this->belongsTo(Service::class);
    }
    public function getIconAttribute($value)
    {
        return $value ? Storage::url($value) : null;
    }
}
