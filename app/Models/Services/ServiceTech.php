<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

/**
 * @property int $id
 * @property int $service_id
 * @property string $title
 * @property array<array-key, mixed>|null $tags
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Service $service
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceTech newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceTech newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceTech query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceTech whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceTech whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceTech whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceTech whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceTech whereTags($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceTech whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceTech whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ServiceTech extends Model
{
    use HasFactory;
    protected $table = 'service_techs';

    protected $fillable = ['service_id', 'title', 'tags', 'description'];

    protected $casts = [
        'tags' => 'array'
    ];

    public function service() {
        return $this->belongsTo(Service::class);
    }
}
