<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;
use App\Models\Services\ServiceWwd;
use App\Models\Service;


/**
 * @property int $id
 * @property int $wwd_id
 * @property string $title
 * @property string $url
 * @property string|null $img
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read ServiceWwd $wwd
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwdCase newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwdCase newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwdCase query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwdCase whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwdCase whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwdCase whereImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwdCase whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwdCase whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwdCase whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwdCase whereWwdId($value)
 * @mixin \Eloquent
 */
class ServiceWwdCase extends Model
{
    use HasFactory;

    protected $fillable = ['wwd_id', 'title', 'url', 'img'];

    public function wwd() {
        return $this->belongsTo(ServiceWwd::class, 'wwd_id');
    }
    public function getImgAttribute($value)
    {
        return $value ? Storage::url($value) : null;
    }
    public function serviceWwdCase()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
