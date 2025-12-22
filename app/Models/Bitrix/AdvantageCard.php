<?php

namespace App\Models\Bitrix;

use Illuminate\Database\Eloquent\Model;
use App\Models\Bitrix\AdvantageItem;

class AdvantageCard extends Model
{
    protected $table = 'bitrix_advantage_cards';

    protected $fillable = [
        'group_id',
        'order',
        'title',
        'image',
        'icon',
    ];

    public function items()
    {
        return $this->hasMany(AdvantageItem::class, 'card_id');
    }
}
