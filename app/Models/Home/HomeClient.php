<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $title
 * @property string $svg
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $svg_url
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeClient newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeClient newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeClient query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeClient whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeClient whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeClient whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeClient whereSvg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeClient whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeClient whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class HomeClient extends Model
{
    protected $table = 'home_clients';

    protected $fillable = [
        'title',
        'svg',
        'sort',
    ];

    public function getSvgUrlAttribute()
    {
        return $this->svg ? asset('images/icons/' . $this->svg) : null;
    }
}
