<?php

namespace App\Models\Bitrix;

use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $table = 'bitrix_price';

    protected $fillable = [
        'title',
        'time',
        'value',
    ];
}
