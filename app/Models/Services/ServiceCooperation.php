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
 * @property string|null $img
 * @property array<array-key, mixed>|null $content
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Service $service
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCooperation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCooperation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCooperation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCooperation whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCooperation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCooperation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCooperation whereImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCooperation whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCooperation whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCooperation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ServiceCooperation extends Model
{
    use HasFactory;

    protected $fillable = ['service_id', 'title', 'img', 'content'];

    protected $casts = [
        'content' => 'array'
    ];

    public function service() {
        return $this->belongsTo(Service::class);
    }
    public function getImgAttribute($value)
    {
        return $value ? Storage::url($value) : null;
    }
}
