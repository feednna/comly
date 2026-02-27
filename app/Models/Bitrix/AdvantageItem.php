<?php

namespace App\Models\Bitrix;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

/**
 * @property int $id
 * @property int $card_id
 * @property string $value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Bitrix\AdvantageCard $card
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageItem whereCardId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdvantageItem whereValue($value)
 * @mixin \Eloquent
 */
class AdvantageItem extends Model
{
    protected $table = 'bitrix_advantage_items';

    protected $fillable = [
        'card_id',
        'value',
        'service_id',
    ];

    public function card()
    {
        return $this->belongsTo(\App\Models\Bitrix\AdvantageCard::class, 'card_id');
    }
    public function service() {
        return $this->belongsTo(Service::class, 'service_id');
    }
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            if (!$item->service_id && $item->card_id) {
                $card = \App\Models\Bitrix\AdvantageCard::find($item->card_id);
                if ($card) {
                    $item->service_id = $card->service_id;
                }
            }
        });
    }
}
