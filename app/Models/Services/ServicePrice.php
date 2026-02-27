<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

/**
 * @property int $id
 * @property int $service_id
 * @property string $title
 * @property string|null $description
 * @property array<array-key, mixed>|null $content
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Service $service
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServicePrice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServicePrice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServicePrice query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServicePrice whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServicePrice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServicePrice whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServicePrice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServicePrice whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServicePrice whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServicePrice whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ServicePrice extends Model
{
    use HasFactory;

    protected $fillable = ['service_id', 'title', 'description', 'content'];

    protected $casts = [
        'content' => 'array'
    ];

    public function service() {
        return $this->belongsTo(Service::class);
    }
}
