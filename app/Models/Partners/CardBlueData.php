<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardBlueData newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardBlueData newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardBlueData query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardBlueData whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardBlueData whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardBlueData whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardBlueData whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CardBlueData extends Model
{
    protected $table = 'partners_card_blue_data';

    protected $fillable = [
        'title',
    ];
}
