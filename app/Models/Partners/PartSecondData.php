<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $data
 * @property bool $svg
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartSecondData newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartSecondData newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartSecondData query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartSecondData whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartSecondData whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartSecondData whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartSecondData whereSvg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartSecondData whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class PartSecondData extends Model
{
    protected $table = 'partners_part_second_data';

    protected $fillable = [
        'data',
        'svg',
    ];

    protected $casts = [
        'svg' => 'boolean',
    ];
}
