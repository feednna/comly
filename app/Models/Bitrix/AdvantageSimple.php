<?php

namespace App\Models\Bitrix;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $icon
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageSimple newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageSimple newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageSimple query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageSimple whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageSimple whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageSimple whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageSimple whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageSimple whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class AdvantageSimple extends Model
{
    protected $table = 'bitrix_advantage_simple';

    protected $fillable = [
        'title',
        'icon',
    ];
}
