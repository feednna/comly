<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

/**
 * @property int $id
 * @property int $service_id
 * @property string $title
 * @property array<array-key, mixed>|null $list
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Services\ServiceWwdCase> $cases
 * @property-read int|null $cases_count
 * @property-read Service $service
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwd newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwd newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwd query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwd whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwd whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwd whereList($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwd whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwd whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceWwd whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ServiceWwd extends Model
{
    use HasFactory;

    protected $fillable = ['service_id', 'title', 'list'];
    protected $table = 'service_wwd';

    protected $casts = [
        'list' => 'array'
    ];

     public function wwdBlocks()
    {
        return $this->hasMany(ServiceWwd::class, 'service_id', 'id')->orderBy('id');

    }
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    // public function wwdBlocks()
    // {
    //     return $this->hasMany(\App\Models\Services\ServiceWwd::class, 'service_id', 'id');
    // }
}
