<?php

namespace App\Models\Bitrix;

use Illuminate\Database\Eloquent\Model;

class AdvantageItem extends Model
{
    protected $table = 'bitrix_advantage_items';

    protected $fillable = [
        'card_id',
        'value',
    ];

    public function card()
    {
        return $this->belongsTo(\App\Models\Bitrix\AdvantageCard::class, 'card_id');
    }
}
