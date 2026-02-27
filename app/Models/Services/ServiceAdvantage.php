<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;


/**
 * @property int $id
 * @property int $service_id
 * @property string $title
 * @property string|null $icon
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Service $service
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAdvantage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAdvantage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAdvantage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAdvantage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAdvantage whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAdvantage whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAdvantage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAdvantage whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAdvantage whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAdvantage whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ServiceAdvantage extends Model
{
    use HasFactory;

    protected $fillable = ['service_id', 'title', 'icon', 'description'];

    public function service() {
        return $this->belongsTo(Service::class);
    }
    public function getIconAttribute($value)
    {
        return $value ? Storage::url($value) : null;
    }
}
