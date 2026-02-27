<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

/**
 * @property int $id
 * @property int $service_id
 * @property string $title
 * @property array<array-key, mixed>|null $content
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Service $service
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordionStep newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordionStep newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordionStep query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordionStep whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordionStep whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordionStep whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordionStep whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordionStep whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordionStep whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ServiceAccordionStep extends Model
{
    use HasFactory;

    protected $fillable = ['service_id', 'title', 'content'];

    protected $casts = [
        'content' => 'array'
    ];

    public function service() {
        return $this->belongsTo(Service::class);
    }
}
