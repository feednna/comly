<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

/**
 * @property int $id
 * @property int $service_id
 * @property string $title
 * @property string|null $content
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Service $service
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordion query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordion whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordion whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordion whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceAccordion whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ServiceAccordion extends Model
{
    use HasFactory;

    protected $table = 'service_accordion';
    protected $fillable = ['service_id', 'title', 'content'];

    protected $casts = [
        'content' => 'string'
    ];

    public function service() {
        return $this->belongsTo(Service::class);
    }
}
