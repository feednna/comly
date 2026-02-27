<?php

namespace App\Models\Bitrix;

use Illuminate\Database\Eloquent\Model;
use App\Models\Bitrix\AdvantageItem;
use App\Models\Service;

/**
 * @property int $id
 * @property int $group_id
 * @property int $order
 * @property string|null $title
 * @property string|null $image
 * @property string|null $icon
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, AdvantageItem> $items
 * @property-read int|null $items_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageCard newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageCard newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageCard query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageCard whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageCard whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageCard whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageCard whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageCard whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageCard whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageCard whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageCard whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class AdvantageCard extends Model
{
    protected $table = 'bitrix_advantage_cards';

    protected $fillable = [
        'group_id',
        'order',
        'title',
        'image',
        'icon',
        'service_id'
    ];

    public function items()
    {
        return $this->hasMany(AdvantageItem::class, 'card_id');
        // return $this->belongsTo(Service::class);
    }
    public function service() {
        return $this->belongsTo(Service::class);
    }
}
