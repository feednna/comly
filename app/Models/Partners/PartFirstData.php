<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $data
 * @property bool $svg
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartFirstData newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartFirstData newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartFirstData query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartFirstData whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartFirstData whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartFirstData whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartFirstData whereSvg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PartFirstData whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class PartFirstData extends Model
{
    protected $table = 'partners_part_first_data';

    protected $fillable = [
        'data',
        'svg',
    ];

    protected $casts = [
        'svg' => 'boolean',
    ];
}
